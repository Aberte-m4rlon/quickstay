<?php

use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\Owner\PropertyController;
use App\Http\Controllers\OwnerMessageController;
use App\Http\Controllers\OwnerProfileController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PropertyFeedbackController;
use App\Http\Controllers\Renter\InquiryController;
use App\Http\Controllers\Renter\ReviewController;
use App\Http\Controllers\Renter\SearchController;
use App\Http\Controllers\RenterMessageController;
use App\Http\Controllers\RenterProfileController;
use Illuminate\Support\Facades\Route;

// -----------------------------------------------------------------------------
// PUBLIC LANDING & STAY SHOWCASE
// -----------------------------------------------------------------------------
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/stays/{id}', [HomeController::class, 'show'])->name('stays.show');

// -----------------------------------------------------------------------------
// DASHBOARD REDIRECT BY ROLE
// -----------------------------------------------------------------------------
Route::get('/dashboard', function () {
    $user = auth()->user();

    return match ($user->role) {
        'admin' => redirect()->route('admin.dashboard'),
        'owner' => redirect()->route('owner.dashboard'),
        default => redirect()->route('renter.dashboard'),
    };
})->middleware(['auth'])->name('dashboard');

// -----------------------------------------------------------------------------
// SHARED PROFILE REDIRECT / ROUTES
// -----------------------------------------------------------------------------
Route::middleware('auth')->group(function () {
    Route::get('/profile', function () {
        $role = auth()->user()->role ?? 'renter';
        return match ($role) {
            'admin' => redirect()->route('admin.profile'),
            'owner' => redirect()->route('owner.profile.edit'),
            default => redirect()->route('renter.profile.edit'),
        };
    })->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::post('/profile', [ProfileController::class, 'update']);
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// -----------------------------------------------------------------------------
// ADMIN ROUTES
// -----------------------------------------------------------------------------
Route::middleware(['auth', 'role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
        Route::get('/properties', [AdminController::class, 'properties'])->name('properties');
        Route::post('/properties/{id}/approve', [AdminController::class, 'approve'])->name('properties.approve');
        Route::post('/properties/{id}/reject', [AdminController::class, 'reject'])->name('properties.reject');
        Route::delete('/properties/{id}', [AdminController::class, 'destroyProperty'])->name('properties.destroy');

        Route::get('/users', [AdminController::class, 'users'])->name('users');
        Route::post('/users/{id}/verify', [AdminController::class, 'verifyUser'])->name('users.verify');

        Route::get('/feedbacks', [AdminController::class, 'feedbacks'])->name('feedbacks');
        Route::delete('/feedbacks/{id}', [AdminController::class, 'destroyFeedback'])->name('feedbacks.destroy');

        Route::get('/info', [AdminController::class, 'info'])->name('info');
        Route::get('/profile', [AdminController::class, 'profile'])->name('profile');
        Route::get('/settings', [AdminController::class, 'settings'])->name('settings');
        Route::patch('/settings', [AdminController::class, 'updateSettings'])->name('settings.update');
        Route::post('/settings', [AdminController::class, 'updateSettings']);
    });

// -----------------------------------------------------------------------------
// OWNER ROUTES
// -----------------------------------------------------------------------------
Route::middleware(['auth', 'role:owner'])
    ->prefix('owner')
    ->name('owner.')
    ->group(function () {
        Route::get('/dashboard', [PropertyController::class, 'index'])->name('dashboard');
        Route::get('/properties/create', [PropertyController::class, 'create'])->name('properties.create');
        Route::post('/properties', [PropertyController::class, 'store'])->name('properties.store');
        Route::get('/properties/{property}/edit', [PropertyController::class, 'edit'])->name('properties.edit');
        Route::put('/properties/{property}', [PropertyController::class, 'update'])->name('properties.update');
        Route::delete('/properties/{property}', [PropertyController::class, 'destroy'])->name('properties.destroy');
        Route::post('/properties/{property}/status', [PropertyController::class, 'updateStatus'])->name('properties.status');
        Route::post('/inquiries/{inquiry}/status', [PropertyController::class, 'updateInquiryStatus'])->name('inquiries.status');

        // Messaging
        Route::get('/messages', [OwnerMessageController::class, 'index'])->name('messages.index');
        Route::post('/messages/send', [OwnerMessageController::class, 'send'])->name('messages.send');
        Route::post('/messages/{id}/mark-read', [OwnerMessageController::class, 'markRead'])->name('messages.mark_read');

        // Profile
        Route::get('/profile', [OwnerProfileController::class, 'edit'])->name('profile.edit');
        Route::post('/profile', [OwnerProfileController::class, 'update'])->name('profile.update');
    });

// -----------------------------------------------------------------------------
// RENTER ROUTES
// -----------------------------------------------------------------------------
Route::middleware(['auth', 'role:renter'])
    ->prefix('renter')
    ->name('renter.')
    ->group(function () {
        Route::get('/dashboard', [SearchController::class, 'index'])->name('dashboard');
        Route::get('/properties/{id}', [SearchController::class, 'show'])->name('properties.show');
        Route::post('/properties/{id}/inquiries', [InquiryController::class, 'store'])->name('inquiries.store');
        Route::post('/properties/{id}/reviews', [ReviewController::class, 'store'])->name('reviews.store');
        Route::post('/properties/{id}/feedback', [PropertyFeedbackController::class, 'store'])->name('feedback.store');

        // Messaging
        Route::get('/messages', [RenterMessageController::class, 'index'])->name('messages.index');
        Route::get('/messages/chat/{property}', [RenterMessageController::class, 'chat'])->name('messages.chat');
        Route::post('/messages/send', [RenterMessageController::class, 'send'])->name('messages.send');

        // Profile
        Route::get('/profile', [RenterProfileController::class, 'edit'])->name('profile.edit');
        Route::post('/profile', [RenterProfileController::class, 'update'])->name('profile.update');
    });

// Shared feedback endpoint (authenticated users)
Route::post('/properties/{property}/feedback', [PropertyFeedbackController::class, 'store'])
    ->name('property.feedback.store')
    ->middleware('auth');

// Shortcut alias for property chat
Route::get('/messages/chat/{property}', [RenterMessageController::class, 'chat'])
    ->name('messages.chat')
    ->middleware(['auth', 'role:renter']);

require __DIR__ . '/auth.php';
