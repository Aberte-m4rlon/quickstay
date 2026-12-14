<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserTableSeeder extends Seeder
{
    /**
     * Run the user seeds for Oriental Mindoro boarding houses.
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
                'address' => 'Brgy. Camilmil, Calapan City, Oriental Mindoro',
                'bio' => 'MindoroStay Administrator & Oriental Mindoro Host Verification Lead.',
            ],
            [
                'email' => 'owner@example.com',
                'name' => 'Marco Santos',
                'role' => 'owner',
                'is_verified' => true,
                'phone' => '+63 917 812 4401',
                'contact_number' => '+63 917 812 4401',
                'address' => 'Brgy. Ibaba East, Calapan City, Oriental Mindoro',
                'bio' => 'Accredited boarding house operator in Calapan City and Naujan serving college students and provincial government staff.',
            ],
            [
                'email' => 'claire.owner@example.com',
                'name' => 'Claire Mendoza',
                'role' => 'owner',
                'is_verified' => true,
                'phone' => '+63 918 643 2219',
                'contact_number' => '+63 918 643 2219',
                'address' => 'Brgy. Poblacion, Victoria, Oriental Mindoro',
                'bio' => 'Student boarding house host near MinSU Main Campus in Victoria and Socorro.',
            ],
            [
                'email' => 'rafael.owner@example.com',
                'name' => 'Rafael Cruz',
                'role' => 'owner',
                'is_verified' => false,
                'phone' => '+63 922 709 8832',
                'contact_number' => '+63 922 709 8832',
                'address' => 'Zone II, Pinamalayan, Oriental Mindoro',
                'bio' => 'Southern Oriental Mindoro boarding house host with stays across Pinamalayan, Roxas, and Bongabong.',
            ],
            [
                'email' => 'renter@example.com',
                'name' => 'Sophia Reyes',
                'role' => 'renter',
                'is_verified' => true,
                'phone' => '+63 917 320 9912',
                'contact_number' => '+63 917 320 9912',
                'address' => 'Brgy. Lalud, Calapan City, Oriental Mindoro',
                'bio' => 'Board reviewee looking for a quiet, bright single boarding room near downtown Calapan.',
            ],
            [
                'email' => 'miguel.renter@example.com',
                'name' => 'Miguel Tan',
                'role' => 'renter',
                'is_verified' => true,
                'phone' => '+63 919 441 7765',
                'contact_number' => '+63 919 441 7765',
                'address' => 'Poblacion, Victoria, Oriental Mindoro',
                'bio' => 'Agriculture engineering student searching for affordable bedspacer rooms near MinSU Victoria.',
            ],
            [
                'email' => 'camille.renter@example.com',
                'name' => 'Camille Lim',
                'role' => 'renter',
                'is_verified' => true,
                'phone' => '+63 917 654 1180',
                'contact_number' => '+63 917 654 1180',
                'address' => 'Brgy. Poblacion, Puerto Galera, Oriental Mindoro',
                'bio' => 'Hospitality specialist needing a clean studio boarding stay near Sabang and Poblacion.',
            ],
            [
                'email' => 'joshua.renter@example.com',
                'name' => 'Joshua Villanueva',
                'role' => 'renter',
                'is_verified' => true,
                'phone' => '+63 927 890 3314',
                'contact_number' => '+63 927 890 3314',
                'address' => 'Bagumbayan, Roxas, Oriental Mindoro',
                'bio' => 'Maritime cadet looking for safe male-only boarding quarters near Roxas port.',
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
