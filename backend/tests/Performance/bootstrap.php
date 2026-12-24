<?php

require dirname(__DIR__, 2).'/vendor/autoload.php';

// Runs before Laravel and before RefreshDatabase / DatabaseTruncation can execute.
$env = fn (string $key): string => (string) ($_ENV[$key] ?? getenv($key) ?: '');
if ($env('DB_CONNECTION') === 'sqlite' && $env('DB_DATABASE') === ':memory:' && $env('DB_URL') === '') {
    return;
}
if ($env('APP_ENV') !== 'testing' || $env('DB_CONNECTION') !== 'mysql'
    || $env('DB_DATABASE') !== 'erp_hajj_testing' || $env('DB_HOST') !== '127.0.0.1'
    || $env('DB_PORT') !== '33117' || $env('DB_URL') !== '') {
    throw new RuntimeException('Phase 3 refuses any database except memory SQLite or the isolated port 33117 instance.');
}
$pdo = new PDO('mysql:host=127.0.0.1;port=33117;dbname=erp_hajj_testing', $env('DB_USERNAME'), $env('DB_PASSWORD'));
$server = $pdo->query('select database() as db, @@port as port, @@datadir as datadir, version() as version')->fetch(PDO::FETCH_ASSOC);
$datadir = str_replace('\\', '/', strtolower((string) $server['datadir']));
$localDisposable = str_contains($datadir, '/storage/framework/testing/phase3-mysql-');
$githubActions = $env('GITHUB_ACTIONS') === 'true';
$mysql8 = stripos((string) $server['version'], 'mariadb') === false && preg_match('/^8\./', (string) $server['version']) === 1;
if ($server['db'] !== 'erp_hajj_testing' || (int) $server['port'] !== 33117 || ! $mysql8
    || (! $localDisposable && ! $githubActions)) {
    throw new RuntimeException('The server identity is not a disposable Phase 3 instance.');
}
