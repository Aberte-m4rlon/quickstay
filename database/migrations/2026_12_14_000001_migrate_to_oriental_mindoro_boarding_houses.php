<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Convert any previously seeded Metro Manila/Cebu rows to Oriental Mindoro boarding houses.
     */
    public function up(): void
    {
        if (!Schema::hasTable('properties') || !Schema::hasTable('users')) {
            return;
        }

        $propertyMapping = [
            'Uptown Parkview Sunlit Studio' => [
                'title' => 'Ibaba East Scholar\'s Boarding House',
                'property_type' => 'Single Room',
                'address' => 'J.P. Rizal St, Brgy. Ibaba East, Calapan City, Oriental Mindoro',
                'city' => 'Calapan City',
                'price' => 3800.00,
                'latitude' => 13.4149000,
                'longitude' => 121.1788000,
                'description' => 'Sunlit single boarding rooms two blocks from Divine Word College of Calapan and Calapan City Public Market.',
            ],
            'Salcedo Botanical Co-Living Suite' => [
                'title' => 'Masipit Campus View Ladies Boarding House',
                'property_type' => 'Female-Only Boarding',
                'address' => 'Gov. Infantado St, Brgy. Masipit, Calapan City, Oriental Mindoro',
                'city' => 'Calapan City',
                'price' => 2500.00,
                'latitude' => 13.3869000,
                'longitude' => 121.1603000,
                'description' => 'Safe, breezy ladies-only boarding house along the Masipit campus corridor near MinSU Calapan and Provincial Capitol.',
            ],
            'Katipunan Timber Mezzanine Loft' => [
                'title' => 'Victoria Timber MinSU Boarding House',
                'property_type' => 'Bedspacer',
                'address' => 'Strong Republic Nautical Hwy, Poblacion I, Victoria, Oriental Mindoro',
                'city' => 'Victoria',
                'price' => 1900.00,
                'latitude' => 13.1733000,
                'longitude' => 121.2787000,
                'description' => 'Warm timber student boarding house right in Victoria Poblacion with quick tricycle rides to Mindoro State University.',
            ],
            'Taft Scholars Private Pod Dormitory' => [
                'title' => 'Pinamalayan Garden Shared Boarding',
                'property_type' => 'Shared Room',
                'address' => 'Mabini St, Zone II, Pinamalayan, Oriental Mindoro',
                'city' => 'Pinamalayan',
                'price' => 2800.00,
                'latitude' => 13.0387000,
                'longitude' => 121.4801000,
                'description' => 'Organized 2-person and 4-person boarding rooms near Pinamalayan commercial district and Nautical Highway.',
            ],
            'IT Park Courtyard Tropical Residence' => [
                'title' => 'Puerto Galera Bayview Boarding Residence',
                'property_type' => 'Studio Boarding',
                'address' => 'Concepcion St, Brgy. Poblacion, Puerto Galera, Oriental Mindoro',
                'city' => 'Puerto Galera',
                'price' => 4800.00,
                'latitude' => 13.5008000,
                'longitude' => 120.9544000,
                'description' => 'Tropical courtyard boarding rooms walking distance from Muelle Pier and Poblacion Puerto Galera.',
            ],
            'Ortigas Marble Commons Co-Working Residence' => [
                'title' => 'Naujan Town Commons Boarding House',
                'property_type' => 'Shared Room',
                'address' => 'Estrella St, Poblacion I, Naujan, Oriental Mindoro',
                'city' => 'Naujan',
                'price' => 2400.00,
                'latitude' => 13.3242000,
                'longitude' => 121.3030000,
                'description' => 'Welcoming town-center boarding house minutes from Naujan Public Market and municipal hall.',
            ],
            'Vertis Minimalist North Condo Suite' => [
                'title' => 'Socorro Highway Breeze Boarding House',
                'property_type' => 'Single Room',
                'address' => 'Zone I, Strong Republic Nautical Hwy, Socorro, Oriental Mindoro',
                'city' => 'Socorro',
                'price' => 3200.00,
                'latitude' => 13.0591000,
                'longitude' => 121.4066000,
                'description' => 'Clean single boarding rooms along the Strong Republic Nautical Highway in Zone I, Socorro.',
            ],
            'Kapitolyo Sage Garden Balcony Suite' => [
                'title' => 'Bongabong Campus Gate Boarding House',
                'property_type' => 'Bedspacer',
                'address' => 'Brgy. Poblacion, Bongabong, Oriental Mindoro',
                'city' => 'Bongabong',
                'price' => 2000.00,
                'latitude' => 12.7470000,
                'longitude' => 121.4878000,
                'description' => 'Newly constructed boarding annex minutes from MinSU Bongabong Campus and municipal plaza.',
            ],
        ];

        foreach ($propertyMapping as $oldTitle => $newValues) {
            DB::table('properties')->where('title', $oldTitle)->update($newValues);
        }

        // Default any rows still lacking coordinates to Calapan City center
        DB::table('properties')
            ->whereNull('latitude')
            ->orWhereNull('longitude')
            ->update([
                'latitude' => 13.4149000,
                'longitude' => 121.1788000,
                'city' => 'Calapan City',
            ]);

        $userAddresses = [
            'admin@example.com' => ['address' => 'Brgy. Camilmil, Calapan City, Oriental Mindoro', 'bio' => 'MindoroStay Administrator & Oriental Mindoro Host Verification Lead.'],
            'owner@example.com' => ['address' => 'Brgy. Ibaba East, Calapan City, Oriental Mindoro', 'bio' => 'Accredited boarding house operator in Calapan City and Naujan.'],
            'claire.owner@example.com' => ['address' => 'Brgy. Poblacion, Victoria, Oriental Mindoro', 'bio' => 'Student boarding house host near MinSU Main Campus in Victoria.'],
            'rafael.owner@example.com' => ['address' => 'Zone II, Pinamalayan, Oriental Mindoro', 'bio' => 'Southern Oriental Mindoro boarding house host across Pinamalayan and Roxas.'],
            'renter@example.com' => ['address' => 'Brgy. Lalud, Calapan City, Oriental Mindoro', 'bio' => 'Board reviewee looking for a quiet single boarding room in Calapan City.'],
        ];

        foreach ($userAddresses as $email => $fields) {
            DB::table('users')->where('email', $email)->update($fields);
        }
    }

    public function down(): void
    {
        // Forward-only regional content migration
    }
};
