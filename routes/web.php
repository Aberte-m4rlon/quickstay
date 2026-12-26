<?php

use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\AdminGovernanceController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\Owner\OwnerBillingPortalController;
use App\Http\Controllers\Owner\OwnerManagementController;
use App\Http\Controllers\Owner\PropertyController;
use App\Http\Controllers\OwnerMessageController;
use App\Http\Controllers\OwnerProfileController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PropertyFeedbackController;
use App\Http\Controllers\PublicPagesController;
use App\Http\Controllers\Renter\FavoriteController;
use App\Http\Controllers\Renter\InquiryController;
use App\Http\Controllers\Renter\ReviewController;
use App\Http\Controllers\Renter\SearchController;
use App\Http\Controllers\RenterMessageController;
use App\Http\Controllers\RenterProfileController;
use App\Http\Controllers\Tenant\TenantPortalController;
use Illuminate\Support\Facades\Route;

// -----------------------------------------------------------------------------
// PUBLIC WEBSITE & MINDORO BOARDING HOUSE MARKETPLACE
// -----------------------------------------------------------------------------
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/boarding-houses', [PublicPagesController::class, 'browse'])->name('boarding-houses.index');
Route::get('/search', [PublicPagesController::class, 'browse'])->name('search');
Route::get('/boarding-houses/{id}', [HomeController::class, 'show'])->name('boarding-houses.show');
Route::get('/stays/{id}', [HomeController::class, 'show'])->name('stays.show');

Route::get('/about', [PublicPagesController::class, 'about'])->name('about');
Route::get('/faq', [PublicPagesController::class, 'faq'])->name('faq');
Route::get('/contact', [PublicPagesController::class, 'contact'])->name('contact');
Route::post('/contact', [PublicPagesController::class, 'submitContact'])->name('contact.submit');
Route::get('/terms', [PublicPagesController::class, 'terms'])->name('terms');
Route::get('/privacy', [PublicPagesController::class, 'privacy'])->name('privacy');

// -----------------------------------------------------------------------------
// DASHBOARD REDIRECT BY ROLE
// -----------------------------------------------------------------------------
Route::get('/dashboard', function () {
    $user = auth()->user();

    return match ($user->role) {
        'admin', 'super_admin' => redirect()->route('admin.dashboard'),
        'owner' => redirect()->route('owner.dashboard'),
        default => redirect()->route('renter.dashboard'),
    };
})->middleware(['auth'])->name('dashboard');

// -----------------------------------------------------------------------------
// SHARED AUTHENTICATED ACTIONS
// -----------------------------------------------------------------------------
Route::middleware('auth')->group(function () {
    Route::get('/profile', function () {
        $role = auth()->user()->role ?? 'renter';
        return match ($role) {
            'admin', 'super_admin' => redirect()->route('admin.profile'),
            'owner' => redirect()->route('owner.profile.edit'),
            default => redirect()->route('renter.profile.edit'),
        };
    })->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::post('/profile', [ProfileController::class, 'update']);
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Persistent DB Favorites toggle
    Route::post('/favorites/{property}/toggle', [FavoriteController::class, 'toggle'])->name('favorites.toggle');

    // Shared feedback create & own/admin delete
    Route::post('/properties/{property}/feedback', [PropertyFeedbackController::class, 'store'])->name('property.feedback.store');
    Route::delete('/properties/{property}/feedback/{feedback}', [PropertyFeedbackController::class, 'destroy'])->name('property.feedback.destroy');

    // Notifications across all roles
    Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');
    Route::post('/notifications/{id}/read', [NotificationController::class, 'markRead'])->name('notifications.read');
    Route::post('/notifications/read-all', [NotificationController::class, 'markAllRead'])->name('notifications.read_all');

    // Tenant Application & Reservation Actions from property detail
    Route::post('/stays/{property}/apply', [TenantPortalController::class, 'apply'])->name('tenant.applications.store');
    Route::post('/stays/{property}/reserve', [TenantPortalController::class, 'reserve'])->name('tenant.reservations.store');
});

// -----------------------------------------------------------------------------
// ADMIN & SUPER ADMIN ROUTES
// -----------------------------------------------------------------------------
Route::middleware(['auth', 'role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
        Route::get('/properties', [AdminController::class, 'properties'])->name('properties');
        Route::post('/properties/{id}/approve', [AdminController::class, 'approve'])->name('properties.approve');
        Route::post('/properties/{id}/reject', [AdminController::class, 'reject'])->name('properties.reject');
        Route::post('/properties/{id}/feature', [AdminController::class, 'toggleFeatured'])->name('properties.feature');
        Route::delete('/properties/{id}', [AdminController::class, 'destroyProperty'])->name('properties.destroy');

        Route::get('/users', [AdminController::class, 'users'])->name('users');
        Route::get('/users/{id}/valid-id', [AdminController::class, 'viewUserIdDocument'])->name('users.valid_id');
        Route::post('/users/{id}/verify', [AdminController::class, 'verifyUser'])->name('users.verify');
        Route::post('/users/{id}/suspend', [AdminGovernanceController::class, 'suspendUser'])->name('users.suspend');
        Route::post('/users/{id}/restore', [AdminGovernanceController::class, 'restoreUser'])->name('users.restore');
        Route::post('/verifications/{verification}/decision', [AdminGovernanceController::class, 'decideVerification'])->name('verifications.decision');

        Route::get('/rentals', [AdminGovernanceController::class, 'rentals'])->name('rentals.index');
        Route::get('/payments', [AdminGovernanceController::class, 'payments'])->name('payments.index');
        Route::get('/complaints', [AdminGovernanceController::class, 'complaints'])->name('complaints.index');
        Route::post('/tickets/{id}/update', [AdminGovernanceController::class, 'updateTicket'])->name('tickets.update');
        Route::get('/analytics', [AdminGovernanceController::class, 'analytics'])->name('analytics.index');

        Route::get('/feedbacks', [AdminController::class, 'feedbacks'])->name('feedbacks');
        Route::delete('/feedbacks/{id}', [AdminController::class, 'destroyFeedback'])->name('feedbacks.destroy');
        Route::post('/reviews/{id}/moderate', [AdminGovernanceController::class, 'moderateReview'])->name('reviews.moderate');

        // Super Admin Governance (enforced in controller/permission checks)
        Route::get('/audit-logs', [AdminGovernanceController::class, 'auditLogs'])->name('audit_logs');
        Route::get('/roles', [AdminGovernanceController::class, 'rolesAndAdmins'])->name('roles.index');
        Route::post('/roles/{role}/permissions', [AdminGovernanceController::class, 'updateRolePermissions'])->name('roles.permissions.update');
        Route::post('/admins', [AdminGovernanceController::class, 'storeAdmin'])->name('admins.store');

        Route::get('/info', [AdminController::class, 'info'])->name('info');
        Route::get('/profile', [AdminController::class, 'profile'])->name('profile');
        Route::get('/settings', [AdminController::class, 'settings'])->name('settings');
        Route::patch('/settings', [AdminController::class, 'updateSettings'])->name('settings.update');
        Route::post('/settings', [AdminController::class, 'updateSettings']);
    });

// -----------------------------------------------------------------------------
// BOARDING HOUSE OWNER ROUTES
// -----------------------------------------------------------------------------
Route::middleware(['auth', 'role:owner'])
    ->prefix('owner')
    ->name('owner.')
    ->group(function () {
        Route::get('/dashboard', [PropertyController::class, 'index'])->name('dashboard');
        Route::get('/properties', [OwnerBillingPortalController::class, 'propertiesIndex'])->name('properties.index');
        Route::get('/properties/create', [PropertyController::class, 'create'])->name('properties.create');
        Route::post('/properties', [PropertyController::class, 'store'])->name('properties.store');
        Route::get('/properties/{property}/edit', [PropertyController::class, 'edit'])->name('properties.edit');
        Route::put('/properties/{property}', [PropertyController::class, 'update'])->name('properties.update');
        Route::delete('/properties/{property}', [PropertyController::class, 'destroy'])->name('properties.destroy');
        Route::post('/properties/{property}/status', [PropertyController::class, 'updateStatus'])->name('properties.status');
        Route::delete('/properties/{property}/images/{image}', [PropertyController::class, 'destroyImage'])->name('properties.images.destroy');
        Route::post('/properties/{property}/roommates', [PropertyController::class, 'storeRoommate'])->name('properties.roommates.store');
        Route::delete('/properties/{property}/roommates/{roommate}', [PropertyController::class, 'destroyRoommate'])->name('properties.roommates.destroy');
        Route::post('/inquiries/{inquiry}/status', [PropertyController::class, 'updateInquiryStatus'])->name('inquiries.status');

        // Rooms & Bedspaces
        Route::get('/rooms', [OwnerManagementController::class, 'rooms'])->name('rooms.index');
        Route::post('/properties/{property}/rooms', [OwnerManagementController::class, 'storeRoom'])->name('rooms.store');
        Route::put('/rooms/{room}', [OwnerManagementController::class, 'updateRoom'])->name('rooms.update');
        Route::delete('/rooms/{room}', [OwnerManagementController::class, 'destroyRoom'])->name('rooms.destroy');
        Route::post('/rooms/{room}/bedspaces', [OwnerManagementController::class, 'storeBedspace'])->name('bedspaces.store');
        Route::post('/bedspaces/{bedspace}/status', [OwnerManagementController::class, 'updateBedspaceStatus'])->name('bedspaces.status');
        Route::delete('/bedspaces/{bedspace}', [OwnerManagementController::class, 'destroyBedspace'])->name('bedspaces.destroy');

        // Applications, Reservations, Tenants (7-tab profile), Contracts
        Route::get('/applications', [OwnerManagementController::class, 'applications'])->name('applications.index');
        Route::post('/applications/{id}/review', [OwnerManagementController::class, 'reviewApplication'])->name('applications.review');
        Route::get('/reservations', [OwnerManagementController::class, 'reservations'])->name('reservations.index');
        Route::post('/reservations/{id}/confirm', [OwnerManagementController::class, 'confirmReservation'])->name('reservations.confirm');
        Route::post('/reservations/{id}/cancel', [OwnerManagementController::class, 'cancelReservation'])->name('reservations.cancel');
        Route::get('/tenants', [OwnerManagementController::class, 'tenants'])->name('tenants.index');
        Route::get('/tenants/create', [OwnerBillingPortalController::class, 'tenantCreate'])->name('tenants.create');
        Route::post('/tenants/create', [OwnerBillingPortalController::class, 'tenantStore'])->name('tenants.store');
        Route::post('/tenants/assign', [OwnerManagementController::class, 'assignTenant'])->name('tenants.assign');
        Route::get('/tenants/{id}', [OwnerBillingPortalController::class, 'tenantShow'])->name('tenants.show');
        Route::put('/tenants/{id}', [OwnerBillingPortalController::class, 'tenantUpdate'])->name('tenants.update');
        Route::post('/tenants/{id}/remind', [OwnerBillingPortalController::class, 'sendTenantReminder'])->name('tenants.remind');
        Route::get('/contracts', [OwnerManagementController::class, 'contracts'])->name('contracts.index');
        Route::get('/contracts/{contract}', [OwnerBillingPortalController::class, 'contractShow'])->name('contracts.show');
        Route::post('/contracts/{contract}/renew', [OwnerBillingPortalController::class, 'renewContract'])->name('contracts.renew');
        Route::post('/contracts/{contract}/move-out', [OwnerManagementController::class, 'moveOutContract'])->name('contracts.move_out');
        Route::post('/contracts/{contract}/settle-move-out', [OwnerBillingPortalController::class, 'moveOutSettlement'])->name('contracts.settle_move_out');

        // Rent Collection, Outstanding Balances, Payment History, Receipts, Expenses, Maintenance, Reports, Settings
        Route::redirect('/billing', '/owner/rent-collection')->name('billing.legacy');
        Route::get('/rent-collection', [OwnerManagementController::class, 'rentCollection'])->name('billing.index');
        Route::get('/balances', [OwnerBillingPortalController::class, 'balances'])->name('balances.index');
        Route::get('/payments/history', [OwnerBillingPortalController::class, 'paymentHistory'])->name('payments.history');
        Route::post('/invoices/generate-monthly', [OwnerManagementController::class, 'generateMonthlyInvoices'])->name('invoices.generate');
        Route::post('/invoices', [OwnerManagementController::class, 'storeInvoice'])->name('invoices.store');
        Route::get('/invoices/{invoice}', [OwnerBillingPortalController::class, 'invoiceShow'])->name('invoices.show');
        Route::get('/invoices/{invoice}/print', [OwnerBillingPortalController::class, 'invoicePrint'])->name('invoices.print');
        Route::post('/invoices/{invoice}/items', [OwnerBillingPortalController::class, 'addInvoiceItem'])->name('invoices.items.store');
        Route::post('/invoices/{invoice}/adjustments', [OwnerBillingPortalController::class, 'recordAdjustment'])->name('invoices.adjustments.store');
        Route::post('/invoices/{invoice}/manual-payment', [OwnerManagementController::class, 'recordManualPayment'])->name('invoices.manual_payment');
        Route::post('/invoices/{invoice}/remind', [OwnerManagementController::class, 'sendInvoiceReminder'])->name('invoices.remind');
        Route::post('/payments/{payment}/verify', [OwnerManagementController::class, 'verifyPayment'])->name('payments.verify');
        Route::get('/receipts/{payment}', [OwnerBillingPortalController::class, 'receiptShow'])->name('receipts.show');
        Route::get('/expenses', [OwnerManagementController::class, 'expenses'])->name('expenses.index');
        Route::post('/expenses', [OwnerManagementController::class, 'storeExpense'])->name('expenses.store');
        Route::delete('/expenses/{id}', [OwnerManagementController::class, 'destroyExpense'])->name('expenses.destroy');
        Route::get('/maintenance', [OwnerManagementController::class, 'maintenance'])->name('maintenance.index');
        Route::post('/maintenance/{id}/status', [OwnerManagementController::class, 'updateMaintenance'])->name('maintenance.update');
        Route::get('/reports', [OwnerManagementController::class, 'reports'])->name('reports.index');
        Route::get('/reports/financial-export', [OwnerBillingPortalController::class, 'exportFinancialReport'])->name('reports.export');
        Route::get('/reports/occupancy', [OwnerBillingPortalController::class, 'occupancyReports'])->name('reports.occupancy');
        Route::get('/notifications', [OwnerBillingPortalController::class, 'notificationsIndex'])->name('notifications.index');
        Route::get('/support', [OwnerBillingPortalController::class, 'supportIndex'])->name('support.index');
        Route::post('/support', [OwnerBillingPortalController::class, 'supportStore'])->name('support.store');
        Route::get('/verification', [OwnerManagementController::class, 'verification'])->name('verification');
        Route::post('/verification', [OwnerManagementController::class, 'submitVerification'])->name('verification.submit');
        Route::get('/settings', [OwnerManagementController::class, 'settings'])->name('settings');
        Route::post('/settings/billing', [OwnerBillingPortalController::class, 'updateBillingSettings'])->name('settings.billing');

        // Messaging
        Route::get('/messages', [OwnerMessageController::class, 'index'])->name('messages.index');
        Route::get('/messages/feed', [OwnerMessageController::class, 'feed'])->name('messages.feed');
        Route::post('/messages/send', [OwnerMessageController::class, 'send'])->name('messages.send');
        Route::post('/messages/{id}/mark-read', [OwnerMessageController::class, 'markRead'])->name('messages.mark_read');

        // Profile
        Route::get('/profile', [OwnerProfileController::class, 'edit'])->name('profile.edit');
        Route::post('/profile', [OwnerProfileController::class, 'update'])->name('profile.update');
    });

// -----------------------------------------------------------------------------
// TENANT / ROOM SEEKER PORTAL ROUTES (/tenant/* + preserved /renter/* aliases)
// -----------------------------------------------------------------------------
Route::middleware(['auth', 'role:renter,tenant'])
    ->prefix('tenant')
    ->name('tenant.')
    ->group(function () {
        Route::get('/dashboard', [TenantPortalController::class, 'dashboard'])->name('dashboard');
        Route::get('/saved', [TenantPortalController::class, 'saved'])->name('saved');
        Route::get('/applications', [TenantPortalController::class, 'applications'])->name('applications');
        Route::get('/applications/{id}', [TenantPortalController::class, 'showApplication'])->name('applications.show');
        Route::post('/applications/{id}/withdraw', [TenantPortalController::class, 'withdrawApplication'])->name('applications.withdraw');
        Route::get('/reservations', [TenantPortalController::class, 'reservations'])->name('reservations');
        Route::post('/reservations/{id}/cancel', [TenantPortalController::class, 'cancelReservation'])->name('reservations.cancel');
        Route::get('/contract', [TenantPortalController::class, 'contract'])->name('contract');
        Route::get('/contracts/{id}/print', [TenantPortalController::class, 'contractPrint'])->name('contract.print');
        Route::post('/contract/{id}/renewal', [TenantPortalController::class, 'requestRenewal'])->name('contract.renewal');
        Route::post('/contract/{id}/move-out-notice', [TenantPortalController::class, 'submitMoveOutNotice'])->name('contract.move_out_notice');
        Route::get('/payments', [TenantPortalController::class, 'payments'])->name('payments');
        Route::get('/invoices/{invoice}', [TenantPortalController::class, 'invoiceShow'])->name('invoices.show');
        Route::get('/invoices/{invoice}/print', [TenantPortalController::class, 'invoicePrint'])->name('invoices.print');
        Route::get('/receipts/{payment}', [TenantPortalController::class, 'receiptShow'])->name('receipts.show');
        Route::post('/invoices/{invoice}/pay', [TenantPortalController::class, 'payInvoice'])->name('invoices.pay');
        Route::get('/maintenance', [TenantPortalController::class, 'maintenance'])->name('maintenance');
        Route::post('/maintenance', [TenantPortalController::class, 'storeMaintenance'])->name('maintenance.store');
        Route::get('/support', [TenantPortalController::class, 'support'])->name('support');
        Route::post('/support', [TenantPortalController::class, 'storeSupport'])->name('support.store');
        Route::get('/settings', [TenantPortalController::class, 'settings'])->name('settings');
        Route::patch('/settings', [TenantPortalController::class, 'updateSettings'])->name('settings.update');
    });

Route::middleware(['auth', 'role:renter,tenant'])
    ->prefix('renter')
    ->name('renter.')
    ->group(function () {
        Route::get('/dashboard', [SearchController::class, 'index'])->name('dashboard');
        Route::get('/properties/{id}', [SearchController::class, 'show'])->name('properties.show');
        Route::post('/properties/{id}/inquiries', [InquiryController::class, 'store'])->name('inquiries.store');
        Route::delete('/inquiries/{inquiry}', [InquiryController::class, 'destroy'])->name('inquiries.destroy');
        Route::post('/properties/{id}/reviews', [ReviewController::class, 'store'])->name('reviews.store');
        Route::post('/properties/{id}/feedback', [PropertyFeedbackController::class, 'store'])->name('feedback.store');

        // Messaging
        Route::get('/messages', [RenterMessageController::class, 'index'])->name('messages.index');
        Route::get('/messages/chat/{property}', [RenterMessageController::class, 'chat'])->name('messages.chat');
        Route::get('/messages/chat/{property}/feed', [RenterMessageController::class, 'feed'])->name('messages.feed');
        Route::post('/messages/send', [RenterMessageController::class, 'send'])->name('messages.send');

        // Profile
        Route::get('/profile', [RenterProfileController::class, 'edit'])->name('profile.edit');
        Route::post('/profile', [RenterProfileController::class, 'update'])->name('profile.update');
    });

// Shortcut alias for property chat
Route::get('/messages/chat/{property}', [RenterMessageController::class, 'chat'])
    ->name('messages.chat')
    ->middleware(['auth', 'role:renter,tenant']);

require __DIR__ . '/auth.php';
