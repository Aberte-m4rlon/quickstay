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

    $setEnv = static function (string $key, string $val): void {
        if (getenv($key) === false || getenv($key) === '') {
            putenv("$key=$val");
            $_ENV[$key] = $val;
            $_SERVER[$key] = $val;
        }
    };

    $setEnv('APP_NAME', 'QuickStay');
    $setEnv('APP_ENV', 'production');
    $setEnv('APP_DEBUG', 'false');
    $setEnv('APP_KEY', 'base64:' . base64_encode(hash('sha256', 'quickstay-vercel-app-key', true)));
    $setEnv('LOG_CHANNEL', 'stderr');
    $setEnv('SESSION_DRIVER', 'cookie');
    $setEnv('CACHE_STORE', 'array');
    $setEnv('QUEUE_CONNECTION', 'sync');
    $setEnv('VIEW_COMPILED_PATH', $storagePath . '/framework/views');
    $setEnv('APP_SERVICES_CACHE', '/tmp/quickstay/bootstrap/cache/services.php');
    $setEnv('APP_PACKAGES_CACHE', '/tmp/quickstay/bootstrap/cache/packages.php');
    $setEnv('APP_CONFIG_CACHE', '/tmp/quickstay/bootstrap/cache/config.php');
    $setEnv('APP_ROUTES_CACHE', '/tmp/quickstay/bootstrap/cache/routes-v7.php');
    $setEnv('APP_EVENTS_CACHE', '/tmp/quickstay/bootstrap/cache/events.php');

    if (!getenv('DB_CONNECTION') || getenv('DB_CONNECTION') === 'sqlite') {
        $setEnv('DB_CONNECTION', 'sqlite');
        $setEnv('DB_DATABASE', '/tmp/quickstay/database.sqlite');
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

    if (getenv('DB_CONNECTION') === 'sqlite') {
        $dbFile = getenv('DB_DATABASE') ?: '/tmp/quickstay/database.sqlite';
        if (!file_exists($dbFile) || filesize($dbFile) === 0) {
            @touch($dbFile);
            try {
                $kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
                $kernel->call('migrate', ['--force' => true]);
                $kernel->call('db:seed', ['--class' => 'UserTableSeeder', '--force' => true]);
            } catch (\Throwable $e) {
                error_log('QuickStay SQLite init warning: ' . $e->getMessage());
            }
        }
    }
}

$app->handleRequest(Illuminate\Http\Request::capture());
