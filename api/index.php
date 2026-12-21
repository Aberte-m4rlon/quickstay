<?php

// Bootstrap Laravel inside Vercel's ephemeral serverless environment
if (getenv('VERCEL')) {
    $storagePath = '/tmp/quickstay/storage';
    foreach ([
        $storagePath . '/framework/views',
        $storagePath . '/framework/cache/data',
        $storagePath . '/framework/sessions',
        $storagePath . '/logs',
        $storagePath . '/app/public',
        '/tmp/quickstay/bootstrap/cache',
    ] as $dir) {
        if (!is_dir($dir)) {
            @mkdir($dir, 0777, true);
        }
    }

    $setEnv = static function (string $key, string $val, bool $force = false): void {
        if ($force || getenv($key) === false || getenv($key) === '') {
            putenv("$key=$val");
            $_ENV[$key] = $val;
            $_SERVER[$key] = $val;
        }
    };

    $setEnv('APP_NAME', 'QuickStay');
    $setEnv('APP_ENV', 'production');
    $setEnv('APP_DEBUG', 'false');
    if (!empty($_SERVER['HTTP_HOST'])) {
        $isHttps = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') || (($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https');
        $setEnv('APP_URL', ($isHttps ? 'https' : 'http') . '://' . $_SERVER['HTTP_HOST']);
    }
    $setEnv('APP_KEY', 'base64:' . base64_encode(hash('sha256', 'quickstay-vercel-app-key', true)));
    $setEnv('LOG_CHANNEL', 'stderr');
    $setEnv('SESSION_DRIVER', 'cookie');
    $setEnv('CACHE_STORE', 'file');
    $setEnv('QUEUE_CONNECTION', 'sync');
    $setEnv('VIEW_COMPILED_PATH', $storagePath . '/framework/views');
    $setEnv('APP_SERVICES_CACHE', '/tmp/quickstay/bootstrap/cache/services.php');
    $setEnv('APP_PACKAGES_CACHE', '/tmp/quickstay/bootstrap/cache/packages.php');
    $setEnv('APP_CONFIG_CACHE', '/tmp/quickstay/bootstrap/cache/config.php');
    $setEnv('APP_ROUTES_CACHE', '/tmp/quickstay/bootstrap/cache/routes-v7.php');
    $setEnv('APP_EVENTS_CACHE', '/tmp/quickstay/bootstrap/cache/events.php');

    foreach (['packages.php', 'services.php'] as $manifest) {
        $src = __DIR__ . '/../bootstrap/cache/' . $manifest;
        $dst = '/tmp/quickstay/bootstrap/cache/' . $manifest;
        if (is_file($src) && !is_file($dst)) {
            @copy($src, $dst);
        }
    }

    // Prefer Supabase / PostgreSQL whenever any valid Postgres connection env var is present
    $postgresUrl = null;
    foreach (['SUPABASE_DB_URL', 'SUPABASE_DATABASE_URL', 'DATABASE_URL', 'POSTGRES_URL', 'DB_URL'] as $envKey) {
        $candidate = getenv($envKey);
        if (
            is_string($candidate)
            && (str_starts_with($candidate, 'postgres://') || str_starts_with($candidate, 'postgresql://'))
            && !str_contains($candidate, '[YOUR-PASSWORD]')
        ) {
            $postgresUrl = $candidate;
            break;
        }
    }

    $hasPostgresHost = getenv('DB_HOST') && getenv('DB_HOST') !== '127.0.0.1';
    $hasPostgresPassword = getenv('DB_PASSWORD') !== false && getenv('DB_PASSWORD') !== '';

    if ($postgresUrl || ($hasPostgresHost && $hasPostgresPassword)) {
        $setEnv('DB_CONNECTION', 'pgsql', true);
        if ($postgresUrl) {
            $setEnv('DB_URL', $postgresUrl, true);
        }
        $setEnv('DB_SSLMODE', 'require');
    } else {
        // Ephemeral fallback when Supabase DB password/URI has not been added on Vercel yet
        $setEnv('DB_CONNECTION', 'sqlite', true);
        $setEnv('DB_DATABASE', '/tmp/quickstay/database.sqlite', true);
    }

    $_SERVER['SCRIPT_NAME'] = '/index.php';
    $_SERVER['PHP_SELF'] = '/index.php';
}

define('LARAVEL_START', microtime(true));

require __DIR__ . '/../vendor/autoload.php';

/** @var \Illuminate\Foundation\Application $app */
$app = require_once __DIR__ . '/../bootstrap/app.php';

if (getenv('VERCEL')) {
    $app->useStoragePath('/tmp/quickstay/storage');

    $dbConnection = getenv('DB_CONNECTION');
    $bootMarker = '/tmp/quickstay/.db_bootstrapped_quickstay_v8';
    $sqliteBootMarker = '/tmp/quickstay/.sqlite_bootstrapped_quickstay_v8';

    if ($dbConnection === 'sqlite') {
        $dbFile = getenv('DB_DATABASE') ?: '/tmp/quickstay/database.sqlite';
        if (!file_exists($dbFile) || filesize($dbFile) === 0 || !file_exists($sqliteBootMarker)) {
            $lockHandle = @fopen('/tmp/quickstay/.sqlite_init.lock', 'c');
            if ($lockHandle) {
                @flock($lockHandle, LOCK_EX);
            }
            try {
                clearstatcache(true, $dbFile);
                clearstatcache(true, $sqliteBootMarker);

                if (!file_exists($sqliteBootMarker)) {
                    $bootLog = '/tmp/quickstay/.boot_error.log';
                    @unlink($bootLog);
                    if (!file_exists($dbFile)) {
                        @touch($dbFile);
                    }
                    $kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
                    $kernel->bootstrap();
                    $migrateExit = $kernel->call('migrate', ['--force' => true]);
                    $migrateOut = trim($kernel->output());
                    if ($migrateExit !== 0) {
                        @file_put_contents($bootLog, "migrate exit={$migrateExit}: {$migrateOut}");
                    }

                    $db = $app->make('db')->connection('sqlite');
                    $schema = $db->getSchemaBuilder();
                    if (
                        !$schema->hasTable('users')
                        || !$schema->hasTable('properties')
                        || !$schema->hasTable('bedspaces')
                        || !$db->table('users')->exists()
                        || !$db->table('properties')->exists()
                        || !$db->table('roles')->exists()
                    ) {
                        $seedExit = $kernel->call('db:seed', ['--force' => true]);
                        $seedOut = trim($kernel->output());
                        if ($seedExit !== 0) {
                            @file_put_contents($bootLog, "seed exit={$seedExit}: {$seedOut}\n", FILE_APPEND);
                        }
                    }
                    @touch($sqliteBootMarker);
                }
            } catch (\Throwable $e) {
                $msg = get_class($e) . ': ' . $e->getMessage() . ' @ ' . basename($e->getFile()) . ':' . $e->getLine();
                error_log('QuickStay SQLite init warning: ' . $msg);
                @file_put_contents('/tmp/quickstay/.boot_error.log', $msg);
                @unlink($sqliteBootMarker);
            } finally {
                if ($lockHandle) {
                    @flock($lockHandle, LOCK_UN);
                    @fclose($lockHandle);
                }
            }
        }
    } elseif ($dbConnection === 'pgsql' && !file_exists($bootMarker)) {
        try {
            $kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
            $kernel->bootstrap();
            $db = $app->make('db')->connection('pgsql');

            $needsMigrate = false;
            $needsSeed = false;

            try {
                $status = $db->selectOne("
                    SELECT
                        (SELECT 1 FROM migrations WHERE migration = '2026_12_20_000003_sync_live_boarding_availability' LIMIT 1) AS has_mig,
                        (SELECT 1 FROM users LIMIT 1) AS has_user,
                        (SELECT 1 FROM properties LIMIT 1) AS has_prop,
                        (SELECT 1 FROM roles LIMIT 1) AS has_role,
                        (SELECT 1 FROM bedspaces LIMIT 1) AS has_bed,
                        (SELECT 1 FROM billing_settings LIMIT 1) AS has_billing_tbl,
                        (SELECT 1 FROM automation_job_logs LIMIT 1) AS has_jobs_tbl
                ");
                $needsMigrate = empty($status?->has_mig);
                $needsSeed = empty($status?->has_user)
                    || empty($status?->has_prop)
                    || empty($status?->has_role)
                    || empty($status?->has_bed);
            } catch (\Throwable) {
                $needsMigrate = true;
            }

            if ($needsMigrate) {
                $kernel->call('migrate', ['--force' => true]);
                $schema = $db->getSchemaBuilder();
                $needsSeed = !$schema->hasTable('users')
                    || !$schema->hasTable('properties')
                    || !$schema->hasTable('roles')
                    || !$schema->hasTable('bedspaces')
                    || !$db->table('users')->exists()
                    || !$db->table('properties')->exists()
                    || !$db->table('roles')->exists()
                    || !$db->table('bedspaces')->exists();
            }

            if ($needsSeed) {
                $kernel->call('db:seed', ['--force' => true]);
            }
            @touch($bootMarker);
        } catch (\Throwable $e) {
            $msg = get_class($e) . ': ' . $e->getMessage() . ' @ ' . basename($e->getFile()) . ':' . $e->getLine();
            error_log('QuickStay Supabase PostgreSQL bootstrap warning: ' . $msg);
            @file_put_contents('/tmp/quickstay/.boot_error.log', $msg);
        }
    }
}

$app->handleRequest(Illuminate\Http\Request::capture());
