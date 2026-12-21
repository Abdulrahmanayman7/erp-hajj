<?php

/**
 * Concurrent Phase 3 idempotency worker (erp_hajj_testing / port 33117 only).
 */
declare(strict_types=1);

use App\Core\Shared\ApiResponse;
use App\Core\Shared\Exceptions\Phase3DomainException;
use App\Core\Shared\Idempotency\CanonicalRequestHasher;
use App\Core\Shared\Idempotency\IdempotencyStoreInterface;
use App\Core\Tenancy\Models\Tenant;
use App\Core\Tenancy\TenantContext;
use App\Models\User;
use Illuminate\Contracts\Console\Kernel;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

$appKey = getenv('APP_KEY') ?: 'base64:5CoWcBOmTq8bNnYSBX36Y5J2qSZChLVXHKS6FIqn+cI=';
putenv('APP_ENV=testing');
putenv('APP_KEY='.$appKey);
putenv('DB_CONNECTION=mysql');
putenv('DB_HOST=127.0.0.1');
putenv('DB_PORT=33117');
putenv('DB_DATABASE=erp_hajj_testing');
putenv('DB_URL=');
$_ENV['APP_ENV'] = 'testing';
$_ENV['APP_KEY'] = $appKey;
$_ENV['DB_CONNECTION'] = 'mysql';
$_ENV['DB_HOST'] = '127.0.0.1';
$_ENV['DB_PORT'] = '33117';
$_ENV['DB_DATABASE'] = 'erp_hajj_testing';
$_ENV['DB_URL'] = '';

require dirname(__DIR__, 2).'/vendor/autoload.php';
ob_start();
$app = require dirname(__DIR__, 2).'/bootstrap/app.php';
$app->make(Kernel::class)->bootstrap();

/** @var array<string, mixed> $job */
$job = json_decode(base64_decode($argv[1] ?? '', true) ?: '[]', true, 512, JSON_THROW_ON_ERROR);

$configDb = (string) config('database.connections.'.config('database.default').'.database');
$configPort = (string) config('database.connections.'.config('database.default').'.port');
$db = (string) DB::selectOne('select database() as db')->db;
$port = (int) DB::selectOne('select @@port as port')->port;

if ($configDb !== 'erp_hajj_testing' || $db !== 'erp_hajj_testing' || $configPort !== '33117' || $port !== 33117) {
    while (ob_get_level() > 0) {
        ob_end_clean();
    }
    fwrite(STDOUT, json_encode([
        'ok' => false,
        'code' => 'WRONG_DATABASE',
        'db' => $db,
        'port' => $port,
    ], JSON_THROW_ON_ERROR)."\n");
    exit(1);
}

$startAt = (float) ($job['start_at'] ?? 0);
while (microtime(true) < $startAt) {
    usleep(200);
}

$tenant = Tenant::query()->findOrFail((int) $job['tenant_id']);
$user = User::query()->findOrFail((int) $job['user_id']);
Auth::login($user);

try {
    $response = app(TenantContext::class)->runAsTenant($tenant, function () use ($job, $tenant) {
        return app(IdempotencyStoreInterface::class)->remember(
            (int) $tenant->id,
            (string) $job['key'],
            'PUT api/v1/phase3/features/p3.finance.enabled',
            app(CanonicalRequestHasher::class)->hash(['enabled' => true]),
            fn () => ApiResponse::success(['ok' => true, 'enabled' => true]),
        );
    });

    while (ob_get_level() > 0) {
        ob_end_clean();
    }
    fwrite(STDOUT, json_encode([
        'ok' => true,
        'status' => $response->getStatusCode(),
    ], JSON_THROW_ON_ERROR)."\n");
    exit(0);
} catch (Phase3DomainException $e) {
    while (ob_get_level() > 0) {
        ob_end_clean();
    }
    fwrite(STDOUT, json_encode([
        'ok' => true,
        'status' => $e->status,
        'code' => $e->errorCode,
    ], JSON_THROW_ON_ERROR)."\n");
    exit(0);
} catch (Throwable $e) {
    while (ob_get_level() > 0) {
        ob_end_clean();
    }
    fwrite(STDOUT, json_encode([
        'ok' => false,
        'code' => 'WORKER_EXCEPTION',
        'message' => $e->getMessage(),
    ], JSON_THROW_ON_ERROR)."\n");
    exit(1);
}
