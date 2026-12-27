<?php

use App\Core\Shared\Models\Phase3IdempotencyKey;
use App\Core\Tenancy\Models\Tenant;
use Illuminate\Support\Facades\DB;
use Symfony\Component\Process\Process;

beforeEach(function (): void {
    if (! in_array(DB::connection()->getDriverName(), ['mysql', 'mariadb'], true)) {
        $this->markTestSkipped('MySQL/MariaDB-only concurrency verification.');
    }
    expect((string) DB::selectOne('select database() as db')->db)->toBe('erp_hajj_testing');
});

test('concurrent duplicate idempotency keys persist a single completed row', function (): void {
    $tenant = Tenant::factory()->create();
    $owner = provisionTenantRbac($tenant);

    $envName = config('database.default');
    $connection = config("database.connections.{$envName}");
    $env = [
        'APP_ENV' => 'testing',
        'APP_KEY' => (string) (config('app.key') ?: 'base64:5CoWcBOmTq8bNnYSBX36Y5J2qSZChLVXHKS6FIqn+cI='),
        'DB_CONNECTION' => 'mysql',
        'DB_HOST' => '127.0.0.1',
        'DB_PORT' => '33117',
        'DB_DATABASE' => 'erp_hajj_testing',
        'DB_USERNAME' => (string) ($connection['username'] ?? 'root'),
        'DB_PASSWORD' => (string) ($connection['password'] ?? ''),
        'DB_URL' => '',
        'CACHE_STORE' => 'array',
        'QUEUE_CONNECTION' => 'sync',
        'SESSION_DRIVER' => 'array',
    ];

    $startAt = microtime(true) + 1.5;
    $job = [
        'tenant_id' => $tenant->id,
        'user_id' => $owner->id,
        'key' => 'concurrent-key-001',
        'start_at' => $startAt,
    ];
    $payload = base64_encode(json_encode($job, JSON_THROW_ON_ERROR));

    $processes = [];
    for ($i = 0; $i < 2; $i++) {
        $process = new Process(
            [PHP_BINARY, base_path('tests/Concurrency/phase3_idempotency_worker.php'), $payload],
            base_path(),
            $env,
        );
        $process->setTimeout(60);
        $process->start();
        $processes[] = $process;
    }

    $outcomes = [];
    foreach ($processes as $process) {
        $process->wait();
        $raw = trim($process->getOutput()."\n".$process->getErrorOutput());
        expect($process->isSuccessful())->toBeTrue($raw);
        $line = trim($process->getOutput());
        $outcomes[] = json_decode($line, true, 512, JSON_THROW_ON_ERROR);
        expect($outcomes[array_key_last($outcomes)]['ok'] ?? false)->toBeTrue($line);
    }

    withTenant($tenant, function (): void {
        expect(Phase3IdempotencyKey::query()->where('key', 'concurrent-key-001')->count())->toBe(1);
        $row = Phase3IdempotencyKey::query()->where('key', 'concurrent-key-001')->first();
        expect($row)->not->toBeNull()
            ->and((int) $row->response_code)->toBe(200);
    });

    $codes = array_column($outcomes, 'status');
    expect($codes)->each->toBeIn([200, 409]);
    expect(collect($codes)->contains(200))->toBeTrue();
});
