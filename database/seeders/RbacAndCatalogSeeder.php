<?php

namespace Database\Seeders;

use App\Models\Amenity;
use App\Models\Location;
use App\Models\Permission;
use App\Models\Role;
use App\Models\SystemSetting;
use App\Models\User;
use App\Support\Mindoro;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class RbacAndCatalogSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Roles
        $rolesData = [
            'tenant' => ['name' => 'Tenant / Room Seeker', 'description' => 'Search Mindoro boarding houses, apply for rooms/bedspaces, view contracts, and track rent invoices & payments.'],
            'owner' => ['name' => 'Boarding House Owner', 'description' => 'Manage boarding houses, rooms, bedspaces, applications, tenants, contracts, invoices, payments, expenses, and maintenance.'],
            'admin' => ['name' => 'System Administrator', 'description' => 'Verify owners, approve/reject boarding house listings, monitor rentals/payments, moderate reviews, and resolve tickets.'],
            'super_admin' => ['name' => 'Super Administrator', 'description' => 'Full platform governance including administrator accounts, roles & permissions, system settings, and audit logs.'],
        ];

        $roles = [];
        foreach ($rolesData as $slug => $meta) {
            $roles[$slug] = Role::firstOrCreate(['slug' => $slug], $meta);
        }

        // 2. Permissions catalog
        $permsList = [
            ['slug' => 'tenant.apply', 'name' => 'Submit Rental Applications & Reservations', 'module' => 'tenant'],
            ['slug' => 'tenant.pay', 'name' => 'Submit Rent Payments & Receipts', 'module' => 'tenant'],
            ['slug' => 'owner.properties.manage', 'name' => 'Manage Owned Boarding Houses', 'module' => 'owner'],
            ['slug' => 'owner.rooms.manage', 'name' => 'Manage Rooms & Bedspaces', 'module' => 'owner'],
            ['slug' => 'owner.tenants.manage', 'name' => 'Manage Tenants & Contracts', 'module' => 'owner'],
            ['slug' => 'owner.payments.record', 'name' => 'Generate Invoices & Record Payments', 'module' => 'owner'],
            ['slug' => 'listings.approve', 'name' => 'Approve & Publish Boarding House Listings', 'module' => 'admin'],
            ['slug' => 'owners.verify', 'name' => 'Verify Owner Government IDs & Permits', 'module' => 'admin'],
            ['slug' => 'users.manage', 'name' => 'Manage Tenant & Owner Accounts', 'module' => 'admin'],
            ['slug' => 'rentals.monitor', 'name' => 'Monitor Applications, Reservations & Contracts', 'module' => 'admin'],
            ['slug' => 'payments.monitor', 'name' => 'Monitor Invoices & Payment Records', 'module' => 'admin'],
            ['slug' => 'complaints.manage', 'name' => 'Investigate Complaints & Listing Reports', 'module' => 'admin'],
            ['slug' => 'reviews.moderate', 'name' => 'Moderate & Hide Policy-Violating Reviews', 'module' => 'admin'],
            ['slug' => 'support.manage', 'name' => 'Handle User Support Tickets', 'module' => 'admin'],
            ['slug' => 'reports.view', 'name' => 'View Platform Analytics & Reports', 'module' => 'admin'],
            ['slug' => 'audit.view', 'name' => 'Inspect Platform Audit Logs', 'module' => 'super_admin'],
            ['slug' => 'admins.manage', 'name' => 'Create & Manage Administrator Accounts', 'module' => 'super_admin'],
            ['slug' => 'roles.manage', 'name' => 'Configure Role Permissions Matrix', 'module' => 'super_admin'],
            ['slug' => 'settings.manage', 'name' => 'Modify Platform Configuration & Policies', 'module' => 'super_admin'],
        ];

        $perms = [];
        foreach ($permsList as $p) {
            $perms[$p['slug']] = Permission::firstOrCreate(['slug' => $p['slug']], $p);
        }

        // Attach role-permission sets cleanly
        $roles['tenant']->permissions()->syncWithoutDetaching([
            $perms['tenant.apply']->id,
            $perms['tenant.pay']->id,
        ]);

        $roles['owner']->permissions()->syncWithoutDetaching([
            $perms['owner.properties.manage']->id,
            $perms['owner.rooms.manage']->id,
            $perms['owner.tenants.manage']->id,
            $perms['owner.payments.record']->id,
        ]);

        $roles['admin']->permissions()->syncWithoutDetaching([
            $perms['listings.approve']->id,
            $perms['owners.verify']->id,
            $perms['users.manage']->id,
            $perms['rentals.monitor']->id,
            $perms['payments.monitor']->id,
            $perms['complaints.manage']->id,
            $perms['reviews.moderate']->id,
            $perms['support.manage']->id,
            $perms['reports.view']->id,
        ]);

        $roles['super_admin']->permissions()->syncWithoutDetaching(
            collect($perms)->pluck('id')->all()
        );

        // 3. Seed Super Administrator + sync user_roles for all existing users
        $superAdmin = User::firstOrCreate(
            ['email' => 'superadmin@quickstay.ph'],
            [
                'name' => 'Platform Super Admin',
                'password' => Hash::make('secret'),
                'role' => 'super_admin',
                'is_verified' => true,
                'account_status' => 'active',
                'phone' => '+63 43 288 4500',
                'contact_number' => '+63 43 288 4500',
                'address' => 'Brgy. Camilmil, Calapan City, Oriental Mindoro',
                'bio' => 'QuickStay Super Administrator overseeing Oriental & Occidental Mindoro governance.',
                'email_verified_at' => now(),
            ]
        );

        // Also seed a realistic Occidental Mindoro verified landlord + second tenant
        User::firstOrCreate(
            ['email' => 'owner.occidental@quickstay.ph'],
            [
                'name' => 'Elena Magsaysay',
                'password' => Hash::make('secret'),
                'role' => 'owner',
                'is_verified' => true,
                'account_status' => 'active',
                'phone' => '+63 918 552 3341',
                'contact_number' => '+63 918 552 3341',
                'address' => 'Brgy. Pag-Asa, San Jose, Occidental Mindoro',
                'bio' => 'Accredited boarding house operator near OMSC San Jose & Mamburao provincial capitol.',
                'email_verified_at' => now(),
            ]
        );

        foreach (User::all() as $user) {
            $slug = match ($user->role) {
                'super_admin' => 'super_admin',
                'admin' => 'admin',
                'owner' => 'owner',
                default => 'tenant',
            };
            if (isset($roles[$slug])) {
                $user->rbacRoles()->syncWithoutDetaching([$roles[$slug]->id]);
            }
        }

        // 4. Amenities catalog
        foreach (Mindoro::amenitiesCatalog() as $item) {
            Amenity::firstOrCreate(
                ['slug' => strtolower(str_replace([' ', '/'], '-', $item['key']))],
                [
                    'name' => $item['key'],
                    'category' => $item['category'],
                    'icon' => $item['icon'],
                ]
            );
        }

        // 5. Locations table baseline across both Oriental & Occidental Mindoro
        foreach (Mindoro::provinces() as $provName => $provData) {
            foreach ($provData['municipalities'] ?? [] as $muniName => $muniData) {
                $primaryBrgy = $muniData['barangays'][0] ?? 'Poblacion';
                Location::firstOrCreate(
                    [
                        'province' => $provName,
                        'municipality' => $muniName,
                        'barangay' => $primaryBrgy,
                    ],
                    [
                        'street_address' => 'Poblacion Hub, ' . $muniName,
                        'latitude' => $muniData['lat'],
                        'longitude' => $muniData['lng'],
                    ]
                );
            }
        }

        // 6. Platform System Settings
        $defaults = [
            ['key' => 'platform_name', 'value' => 'QuickStay', 'group' => 'branding'],
            ['key' => 'platform_tagline', 'value' => 'Mindoro Boarding House Rental & Management Platform', 'group' => 'branding'],
            ['key' => 'support_email', 'value' => 'hello@quickstay.ph', 'group' => 'contact'],
            ['key' => 'support_phone', 'value' => '+63 43 288 4500', 'group' => 'contact'],
            ['key' => 'reservation_hold_hours', 'value' => '48', 'group' => 'rentals'],
            ['key' => 'default_due_day', 'value' => '5', 'group' => 'billing'],
            ['key' => 'late_fee_percent', 'value' => '5', 'group' => 'billing'],
            ['key' => 'require_owner_verification_before_publish', 'value' => '1', 'group' => 'moderation'],
        ];

        foreach ($defaults as $setting) {
            SystemSetting::firstOrCreate(
                ['key' => $setting['key']],
                ['value' => $setting['value'], 'group' => $setting['group'], 'updated_by' => $superAdmin->id]
            );
        }
    }
}
