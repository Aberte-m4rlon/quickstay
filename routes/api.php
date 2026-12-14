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

    return response()->json([
        'app' => config('app.name'),
        'vercel' => (bool) (getenv('VERCEL') || env('VERCEL')),
        'db_connection' => $connection,
        'sqlite_path_exists' => $connection === 'sqlite' ? is_file((string) config('database.connections.sqlite.database')) : null,
        'tables' => $tableStatus,
        'boot_error' => $bootError,
    ]);
});
