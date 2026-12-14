<?php

use App\Http\Controllers\Api\PropertyApiController;
use Illuminate\Support\Facades\Route;

Route::get('/ping', function () {
    return response()->json(['message' => 'QuickStay API working']);
});

Route::get('/properties/nearby', [PropertyApiController::class, 'index'])->name('api.properties.nearby');
