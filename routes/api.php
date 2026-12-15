<?php

use App\Http\Controllers\Api\PropertyApiController;
use Illuminate\Support\Facades\Route;

Route::get('/ping', function () {
    return response()->json(['message' => 'QuickStay API working']);
});

Route::get('/properties/nearby', [PropertyApiController::class, 'index'])->name('api.properties.nearby');

Route::get('/health', function () {
    $connection = config('database.default');
    $tables = ['users', 'roles', 'properties', 'rooms', 'bedspaces', 'migrations'];
    $tableStatus = [];

    foreach ($tables as $table) {
        try {
            $exists = \Illuminate\Support\Facades\Schema::hasTable($table);
            $tableStatus[$table] = [
                'exists' => $exists,
                'count' => $exists ? \Illuminate\Support\Facades\DB::table($table)->count() : null,
            ];
        } catch (\Throwable $e) {
            $tableStatus[$table] = [
                'exists' => false,
                'error' => get_class($e) . ': ' . $e->getMessage(),
            ];
        }
    }

    $bootErrorPath = '/tmp/quickstay/.boot_error.log';
    $bootError = is_file($bootErrorPath) ? trim((string) @file_get_contents($bootErrorPath)) : null;

    $fallbackKey = 'base64:' . base64_encode(hash('sha256', 'quickstay-vercel-app-key', true));
    $mailDriver = (string) config('mail.default', 'log');

    return response()->json([
        'app' => config('app.name'),
        'vercel' => (bool) (getenv('VERCEL') || env('VERCEL')),
        'db_connection' => $connection,
        'sqlite_path_exists' => $connection === 'sqlite' ? is_file((string) config('database.connections.sqlite.database')) : null,
        'mail_mailer' => $mailDriver,
        'mail_configured' => !in_array($mailDriver, ['log', 'array'], true),
        'storage_configured' => (string) config('services.supabase.url') !== '' && (string) config('services.supabase.service_role_key') !== '',
        'custom_app_key' => (string) config('app.key') !== '' && (string) config('app.key') !== $fallbackKey,
        'tables' => $tableStatus,
        'boot_error' => $bootError,
    ]);
});

// Idempotent scheduled billing cycle trigger (Vercel Cron / external scheduler)
Route::match(['get', 'post'], '/cron/billing', function (\Illuminate\Http\Request $request, \App\Services\MindoroAutomationService $automation) {
    $expectedSecret = (string) (env('CRON_SECRET') ?: config('app.key'));
    $provided = (string) ($request->bearerToken() ?: $request->header('X-QuickStay-Cron-Secret') ?: $request->query('token'));

    if ($expectedSecret === '' || $provided === '' || !hash_equals($expectedSecret, $provided)) {
        return response()->json(['error' => 'Unauthorized cron request.'], 401);
    }

    $summary = $automation->runDailyCycle($request->boolean('force'));

    return response()->json([
        'status' => 'ok',
        'summary' => $summary,
    ]);
})->name('api.cron.billing');
