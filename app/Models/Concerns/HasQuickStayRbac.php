<?php

namespace App\Models\Concerns;

use App\Models\AppNotification;
use App\Models\Expense;
use App\Models\MaintenanceRequest;
use App\Models\OwnerVerification;
use App\Models\Payment;
use App\Models\RentalApplication;
use App\Models\RentalContract;
use App\Models\RentInvoice;
use App\Models\Reservation;
use App\Models\Role;
use App\Models\SupportTicket;
use App\Models\TenantRecord;

trait HasQuickStayRbac
{
    public function rbacRoles()
    {
        return $this->belongsToMany(Role::class, 'user_roles')->withPivot('assigned_by')->withTimestamps();
    }

    public function isSuperAdmin(): bool
    {
        if ($this->role === 'super_admin') {
            return true;
        }

        return $this->rbacRoles()->where('slug', 'super_admin')->exists();
    }

    public function isAdmin(): bool
    {
        return in_array($this->role, ['admin', 'super_admin'], true) || $this->isSuperAdmin();
    }

    public function isOwner(): bool
    {
        return $this->role === 'owner';
    }

    public function isTenant(): bool
    {
        return in_array($this->role, ['renter', 'tenant'], true);
    }

    public function hasRole(string|array $roles): bool
    {
        $targets = (array) $roles;
        if (in_array($this->role, $targets, true)) {
            return true;
        }
        $normalized = array_map(fn ($r) => $r === 'renter' ? 'tenant' : $r, $targets);
        return $this->rbacRoles()->whereIn('slug', array_merge($targets, $normalized))->exists();
    }

    public function hasPermission(string $permission): bool
    {
        if ($this->isSuperAdmin()) {
            return true;
        }

        // Check explicit RBAC role-permission assignments
        $hasDbPerm = $this->rbacRoles()
            ->whereHas('permissions', fn ($q) => $q->where('slug', $permission))
            ->exists();

        if ($hasDbPerm) {
            return true;
        }

        // Fallback default permission matrix by primary role when user_roles not customized
        if ($this->rbacRoles()->count() === 0) {
            return in_array($permission, match ($this->role) {
                'admin' => [
                    'listings.approve',
                    'owners.verify',
                    'users.manage',
                    'rentals.monitor',
                    'payments.monitor',
                    'complaints.manage',
                    'reviews.moderate',
                    'support.manage',
                    'reports.view',
                ],
                'owner' => [
                    'owner.properties.manage',
                    'owner.rooms.manage',
                    'owner.tenants.manage',
                    'owner.payments.record',
                ],
                'renter', 'tenant' => [
                    'tenant.apply',
                    'tenant.pay',
                ],
                default => [],
            }, true);
        }

        return false;
    }

    public function roleDisplayLabel(): string
    {
        return match ($this->role) {
            'super_admin' => 'Super Administrator',
            'admin' => 'Administrator',
            'owner' => 'Boarding House Owner',
            default => 'Tenant / Room Seeker',
        };
    }

    protected ?int $cachedUnreadNotificationsCount = null;
    protected ?int $cachedUnreadMessagesCount = null;

    public function appNotifications()
    {
        return $this->hasMany(AppNotification::class, 'user_id')->latest();
    }

    public function unreadNotificationsCount(): int
    {
        if ($this->cachedUnreadNotificationsCount !== null) {
            return $this->cachedUnreadNotificationsCount;
        }

        try {
            return $this->cachedUnreadNotificationsCount = $this->appNotifications()->where('is_read', false)->count();
        } catch (\Throwable) {
            return $this->cachedUnreadNotificationsCount = 0;
        }
    }

    public function unreadMessagesCount(): int
    {
        if ($this->cachedUnreadMessagesCount !== null) {
            return $this->cachedUnreadMessagesCount;
        }

        try {
            return $this->cachedUnreadMessagesCount = \App\Models\Message::where('receiver_id', $this->id)
                ->where('is_read', false)
                ->count();
        } catch (\Throwable) {
            return $this->cachedUnreadMessagesCount = 0;
        }
    }

    public function rentalApplications()
    {
        return $this->hasMany(RentalApplication::class, 'tenant_id')->latest();
    }

    public function reservations()
    {
        return $this->hasMany(Reservation::class, 'tenant_id')->latest();
    }

    public function tenantRecords()
    {
        return $this->hasMany(TenantRecord::class, 'user_id')->latest();
    }

    public function activeTenantRecord()
    {
        return $this->hasOne(TenantRecord::class, 'user_id')->whereIn('status', ['active', 'notice_given'])->latest();
    }

    public function rentalContracts()
    {
        return $this->hasMany(RentalContract::class, 'tenant_user_id')->latest();
    }

    public function rentInvoices()
    {
        return $this->hasMany(RentInvoice::class, 'tenant_user_id')->latest('due_date');
    }

    public function tenantPayments()
    {
        return $this->hasMany(Payment::class, 'tenant_user_id')->latest();
    }

    public function ownerExpenses()
    {
        return $this->hasMany(Expense::class, 'owner_id')->latest('expense_date');
    }

    public function maintenanceRequests()
    {
        return $this->hasMany(MaintenanceRequest::class, 'tenant_user_id')->latest();
    }

    public function ownerVerifications()
    {
        return $this->hasMany(OwnerVerification::class, 'user_id')->latest();
    }

    public function latestOwnerVerification()
    {
        return $this->hasOne(OwnerVerification::class, 'user_id')->latestOfMany();
    }

    public function supportTickets()
    {
        return $this->hasMany(SupportTicket::class, 'user_id')->latest();
    }
}
