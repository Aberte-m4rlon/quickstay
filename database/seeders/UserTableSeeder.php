<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserTableSeeder extends Seeder
{
    /**
     * Run the user seeds.
     */
    public function run(): void
    {
        $password = Hash::make('secret');

        $users = [
            [
                'email' => 'admin@example.com',
                'name' => 'Elena Vance',
                'role' => 'admin',
                'is_verified' => true,
                'phone' => '+63 917 555 0100',
                'contact_number' => '+63 917 555 0100',
                'address' => 'Ayala Triangle, Makati City',
                'bio' => 'QuickStay Platform Administrator & Trust Operations Lead.',
            ],
            [
                'email' => 'owner@example.com',
                'name' => 'Marco Santos',
                'role' => 'owner',
                'is_verified' => true,
                'phone' => '+63 917 812 4401',
                'contact_number' => '+63 917 812 4401',
                'address' => 'Bonifacio Global City, Taguig',
                'bio' => 'Boutique urban residence host in BGC and Makati with 5+ years hosting young professionals.',
            ],
            [
                'email' => 'claire.owner@example.com',
                'name' => 'Claire Mendoza',
                'role' => 'owner',
                'is_verified' => true,
                'phone' => '+63 918 643 2219',
                'contact_number' => '+63 918 643 2219',
                'address' => 'Katipunan Ave, Quezon City',
                'bio' => 'Student-friendly loft & study residence operator near Ateneo and UP Diliman.',
            ],
            [
                'email' => 'rafael.owner@example.com',
                'name' => 'Rafael Cruz',
                'role' => 'owner',
                'is_verified' => false,
                'phone' => '+63 922 709 8832',
                'contact_number' => '+63 922 709 8832',
                'address' => 'Lahug, Cebu City',
                'bio' => 'Tropical courtyard boarding residences in Cebu IT Park and Pasig.',
            ],
            [
                'email' => 'renter@example.com',
                'name' => 'Sophia Reyes',
                'role' => 'renter',
                'is_verified' => true,
                'phone' => '+63 917 320 9912',
                'contact_number' => '+63 917 320 9912',
                'address' => 'Salcedo Village, Makati',
                'bio' => 'Product designer looking for quiet, sunlit studios with reliable fiber internet.',
            ],
            [
                'email' => 'miguel.renter@example.com',
                'name' => 'Miguel Tan',
                'role' => 'renter',
                'is_verified' => true,
                'phone' => '+63 919 441 7765',
                'contact_number' => '+63 919 441 7765',
                'address' => 'Loyola Heights, Quezon City',
                'bio' => 'Graduate architecture student seeking co-living spaces near Katipunan.',
            ],
            [
                'email' => 'camille.renter@example.com',
                'name' => 'Camille Lim',
                'role' => 'renter',
                'is_verified' => true,
                'phone' => '+63 917 654 1180',
                'contact_number' => '+63 917 654 1180',
                'address' => 'Ortigas Center, Pasig',
                'bio' => 'Software engineer working hybrid in Ortigas & BGC.',
            ],
            [
                'email' => 'joshua.renter@example.com',
                'name' => 'Joshua Villanueva',
                'role' => 'renter',
                'is_verified' => true,
                'phone' => '+63 927 890 3314',
                'contact_number' => '+63 927 890 3314',
                'address' => 'Malate, Manila',
                'bio' => 'Medical intern near Taft Avenue.',
            ],
        ];

        foreach ($users as $userData) {
            User::updateOrCreate(
                ['email' => $userData['email']],
                array_merge($userData, [
                    'password' => $password,
                    'email_verified_at' => now(),
                ])
            );
        }
    }
}
