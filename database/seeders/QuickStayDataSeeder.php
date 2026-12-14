<?php

namespace Database\Seeders;

use App\Models\Inquiry;
use App\Models\Message;
use App\Models\Property;
use App\Models\PropertyFeedback;
use App\Models\PropertyImage;
use App\Models\Review;
use App\Models\Roommate;
use App\Models\User;
use Illuminate\Database\Seeder;

class QuickStayDataSeeder extends Seeder
{
    public function run(): void
    {
        $marco = User::where('email', 'owner@example.com')->first();
        $claire = User::where('email', 'claire.owner@example.com')->first();
        $rafael = User::where('email', 'rafael.owner@example.com')->first();

        $sophia = User::where('email', 'renter@example.com')->first();
        $miguel = User::where('email', 'miguel.renter@example.com')->first();
        $camille = User::where('email', 'camille.renter@example.com')->first();
        $joshua = User::where('email', 'joshua.renter@example.com')->first();

        if (!$marco || !$claire || !$rafael || !$sophia) {
            return;
        }

        $propertiesData = [
            [
                'owner_id' => $marco->id,
                'title' => 'Ibaba East Scholar\'s Boarding House',
                'property_type' => 'Single Room',
                'address' => 'J.P. Rizal St, Brgy. Ibaba East, Calapan City, Oriental Mindoro',
                'city' => 'Calapan City',
                'price' => 3800.00,
                'capacity' => 2,
                'available_rooms' => 3,
                'latitude' => 13.4149000,
                'longitude' => 121.1788000,
                'status' => 'available',
                'is_verified' => true,
                'is_featured' => true,
                'image_url' => '/images/properties/studio-bgc.jpg',
                'amenities' => ['Free Wi-Fi', 'Study Desk', 'Sub-metered Water & Power', 'Shared Kitchen', 'Laundry Area', '24/7 CCTV & Gate'],
                'rules' => 'Quiet study hours after 10:00 PM. Visitors allowed in the common receiving area until 8:30 PM. Non-smoking boarding house.',
                'description' => 'Sunlit single boarding rooms two blocks from Divine Word College of Calapan and Calapan City Public Market. Includes a dedicated oak study table, fiber Wi-Fi, shared cooking pantry, and flood-free elevated entry.',
                'gallery' => ['/images/properties/studio-bgc.jpg', '/images/properties/lounge-ortigas.jpg'],
                'roommates' => [],
            ],
            [
                'owner_id' => $marco->id,
                'title' => 'Masipit Campus View Ladies Boarding House',
                'property_type' => 'Female-Only Boarding',
                'address' => 'Gov. Infantado St, Brgy. Masipit, Calapan City, Oriental Mindoro',
                'city' => 'Calapan City',
                'price' => 2500.00,
                'capacity' => 4,
                'available_rooms' => 2,
                'latitude' => 13.3869000,
                'longitude' => 121.1603000,
                'status' => 'partial',
                'is_verified' => true,
                'is_featured' => true,
                'image_url' => '/images/properties/coliving-makati.jpg',
                'amenities' => ['Free Wi-Fi', 'Drinking Water Station', 'Shared Kitchen', 'Laundry Area', 'Electric Fan Included', '24/7 CCTV & Gate'],
                'rules' => 'Female boarders only. Male visitors strictly limited to the front porch until 8:00 PM. Clean-as-you-go pantry.',
                'description' => 'Safe, breezy ladies-only boarding house along the Masipit campus corridor near MinSU Calapan and Provincial Capitol. Every bedspace comes with an individual wooden locker, reading lamp, and weekly common-area cleaning.',
                'gallery' => ['/images/properties/coliving-makati.jpg', '/images/properties/lounge-ortigas.jpg'],
                'roommates' => [
                    ['name' => 'Bea Navarro (BSEd Senior)', 'status' => 'Active'],
                    ['name' => 'Tricia Sy (Junior Accountant)', 'status' => 'Active'],
                ],
            ],
            [
                'owner_id' => $claire->id,
                'title' => 'Victoria Timber MinSU Boarding House',
                'property_type' => 'Bedspacer',
                'address' => 'Strong Republic Nautical Hwy, Poblacion I, Victoria, Oriental Mindoro',
                'city' => 'Victoria',
                'price' => 1900.00,
                'capacity' => 6,
                'available_rooms' => 4,
                'latitude' => 13.1733000,
                'longitude' => 121.2787000,
                'status' => 'available',
                'is_verified' => true,
                'is_featured' => true,
                'image_url' => '/images/properties/loft-katipunan.jpg',
                'amenities' => ['Free Wi-Fi', 'Study Desk', 'Drinking Water Station', 'Laundry Area', '24/7 CCTV & Gate', 'Private Wardrobe / Locker'],
                'rules' => 'Student-friendly curfew exempt with ID scan. Free potable drinking water and bike rack inside gate.',
                'description' => 'Warm timber student boarding house right in Victoria Poblacion with quick tricycle rides to Mindoro State University (MinSU Main Campus). High ceiling airflow, quiet study hallway, and zero hidden utility charges.',
                'gallery' => ['/images/properties/loft-katipunan.jpg', '/images/properties/condo-quezon.jpg'],
                'roommates' => [],
            ],
            [
                'owner_id' => $rafael->id,
                'title' => 'Puerto Galera Bayview Boarding Residence',
                'property_type' => 'Studio Boarding',
                'address' => 'Concepcion St, Brgy. Poblacion, Puerto Galera, Oriental Mindoro',
                'city' => 'Puerto Galera',
                'price' => 4800.00,
                'capacity' => 2,
                'available_rooms' => 2,
                'latitude' => 13.5008000,
                'longitude' => 120.9544000,
                'status' => 'available',
                'is_verified' => true,
                'is_featured' => true,
                'image_url' => '/images/properties/villa-cebu.jpg',
                'amenities' => ['Air Conditioning', 'Free Wi-Fi', 'Private Wardrobe / Locker', 'Laundry Area', '24/7 CCTV & Gate', 'Sub-metered Water & Power'],
                'rules' => 'Ideal for hospitality staff, LGU personnel, and remote workers. 1-month advance, 1-month deposit.',
                'description' => 'Tropical courtyard boarding rooms walking distance from Muelle Pier and Poblacion Puerto Galera. Quiet shaded terrace, backup solar lighting, split-type AC rooms, and secure motorcycle parking.',
                'gallery' => ['/images/properties/villa-cebu.jpg', '/images/properties/suite-pasig.jpg'],
                'roommates' => [],
            ],
            [
                'owner_id' => $claire->id,
                'title' => 'Pinamalayan Garden Shared Boarding',
                'property_type' => 'Shared Room',
                'address' => 'Mabini St, Zone II, Pinamalayan, Oriental Mindoro',
                'city' => 'Pinamalayan',
                'price' => 2800.00,
                'capacity' => 4,
                'available_rooms' => 2,
                'latitude' => 13.0387000,
                'longitude' => 121.4801000,
                'status' => 'partial',
                'is_verified' => true,
                'is_featured' => true,
                'image_url' => '/images/properties/dorm-taft.jpg',
                'amenities' => ['Free Wi-Fi', 'Study Desk', 'Shared Kitchen', 'Electric Fan Included', 'Laundry Area', 'Drinking Water Station'],
                'rules' => 'No loud speakers past 9:30 PM. Shared kitchen clean-up roster posted weekly.',
                'description' => 'Organized 2-person and 4-person boarding rooms near Pinamalayan commercial district, schools, and highway van terminal. Features blackout bed curtains, individual outlets, and shaded sampayan laundry yard.',
                'gallery' => ['/images/properties/dorm-taft.jpg'],
                'roommates' => [
                    ['name' => 'Kevin Ong (Nursing Student)', 'status' => 'Active'],
                    ['name' => 'Paolo Ramos (Bank Trainee)', 'status' => 'Active'],
                ],
            ],
            [
                'owner_id' => $marco->id,
                'title' => 'Naujan Town Commons Boarding House',
                'property_type' => 'Shared Room',
                'address' => 'Estrella St, Poblacion I, Naujan, Oriental Mindoro',
                'city' => 'Naujan',
                'price' => 2400.00,
                'capacity' => 4,
                'available_rooms' => 0,
                'latitude' => 13.3242000,
                'longitude' => 121.3030000,
                'status' => 'full',
                'is_verified' => true,
                'is_featured' => false,
                'image_url' => '/images/properties/lounge-ortigas.jpg',
                'amenities' => ['Free Wi-Fi', 'Shared Kitchen', 'Laundry Area', 'Drinking Water Station', '24/7 CCTV & Gate'],
                'rules' => 'Clean-as-you-go dining hall. Inquire early to join next month move-out waitlist.',
                'description' => 'Welcoming town-center boarding house minutes from Naujan Public Market and municipal hall with spacious dining table and reliable deep-well plus municipal water supply.',
                'gallery' => ['/images/properties/lounge-ortigas.jpg', '/images/properties/coliving-makati.jpg'],
                'roommates' => [
                    ['name' => 'Hannah Yu (Public School Teacher)', 'status' => 'Active'],
                    ['name' => 'Andre Lim (Agricultural Tech.)', 'status' => 'Active'],
                ],
            ],
            [
                'owner_id' => $claire->id,
                'title' => 'Socorro Highway Breeze Boarding House',
                'property_type' => 'Single Room',
                'address' => 'Zone I, Strong Republic Nautical Hwy, Socorro, Oriental Mindoro',
                'city' => 'Socorro',
                'price' => 3200.00,
                'capacity' => 2,
                'available_rooms' => 2,
                'latitude' => 13.0591000,
                'longitude' => 121.4066000,
                'status' => 'available',
                'is_verified' => true,
                'is_featured' => false,
                'image_url' => '/images/properties/condo-quezon.jpg',
                'amenities' => ['Free Wi-Fi', 'Study Desk', 'Shared Kitchen', 'Electric Fan Included', 'Sub-metered Water & Power'],
                'rules' => 'Minimum 1-month stay. Peaceful compound with gated scooter parking.',
                'description' => 'Clean single rooms situated right along the Strong Republic Nautical Highway in Zone I, Socorro—ideal for commuters traveling between Victoria, Pinamalayan, and Pola.',
                'gallery' => ['/images/properties/condo-quezon.jpg'],
                'roommates' => [],
            ],
            [
                'owner_id' => $rafael->id,
                'title' => 'Roxas Southern Harbor Gentlemen\'s Boarding',
                'property_type' => 'Male-Only Boarding',
                'address' => 'Brgy. Bagumbayan, Roxas, Oriental Mindoro',
                'city' => 'Roxas',
                'price' => 2200.00,
                'capacity' => 6,
                'available_rooms' => 3,
                'latitude' => 12.5906000,
                'longitude' => 121.5176000,
                'status' => 'available',
                'is_verified' => true,
                'is_featured' => true,
                'image_url' => '/images/properties/suite-pasig.jpg',
                'amenities' => ['Free Wi-Fi', 'Private Wardrobe / Locker', 'Laundry Area', '24/7 CCTV & Gate', 'Drinking Water Station'],
                'rules' => 'Male boarders only. Curfew gate locked at 10:30 PM with spare key privilege for night-shift port workers.',
                'description' => 'Ventilated concrete-and-hardwood gentlemen\'s boarding house near Dangay Port and Roxas business district. Built with sturdy double-deck bunks, personal lockers, and covered motorcycle bays.',
                'gallery' => ['/images/properties/suite-pasig.jpg'],
                'roommates' => [],
            ],
            [
                'owner_id' => $rafael->id,
                'title' => 'Bongabong Campus Gate Boarding House',
                'property_type' => 'Bedspacer',
                'address' => 'Brgy. Poblacion, Bongabong, Oriental Mindoro',
                'city' => 'Bongabong',
                'price' => 2000.00,
                'capacity' => 4,
                'available_rooms' => 2,
                'latitude' => 12.7470000,
                'longitude' => 121.4878000,
                'status' => 'available',
                'is_verified' => false, // Queued for Admin Verification!
                'is_featured' => false,
                'image_url' => '/images/properties/loft-katipunan.jpg',
                'amenities' => ['Free Wi-Fi', 'Study Desk', 'Shared Kitchen', 'Drinking Water Station', 'Laundry Area'],
                'rules' => 'Student-priority boarding house with quiet study hours 9:00 PM – 6:00 AM.',
                'description' => 'Newly constructed boarding annex minutes from MinSU Bongabong Campus and municipal plaza with spacious study veranda and clean tiled restrooms.',
                'gallery' => ['/images/properties/loft-katipunan.jpg'],
                'roommates' => [],
            ],
        ];

        $createdProperties = [];

        foreach ($propertiesData as $data) {
            $gallery = $data['gallery'] ?? [];
            $roommates = $data['roommates'] ?? [];
            unset($data['gallery'], $data['roommates']);

            $property = Property::updateOrCreate(
                ['title' => $data['title'], 'owner_id' => $data['owner_id']],
                $data
            );

            $createdProperties[$property->title] = $property;

            foreach ($gallery as $imgPath) {
                PropertyImage::firstOrCreate([
                    'property_id' => $property->id,
                    'path' => $imgPath,
                ]);
            }

            foreach ($roommates as $mate) {
                Roommate::firstOrCreate([
                    'property_id' => $property->id,
                    'name' => $mate['name'],
                ], [
                    'status' => $mate['status'],
                ]);
            }
        }

        // Seed realistic Oriental Mindoro boarder reviews & ratings
        $feedbackSeed = [
            ['prop' => 'Ibaba East Scholar\'s Boarding House', 'user' => $sophia, 'rating' => 5, 'comment' => 'Super convenient walk to DWCC and the plaza. Strong fiber Wi-Fi and Sir Marco replies quickly!'],
            ['prop' => 'Ibaba East Scholar\'s Boarding House', 'user' => $camille, 'rating' => 5, 'comment' => 'Very clean common kitchen, peaceful at night, and never had water interruption during brownouts.'],
            ['prop' => 'Masipit Campus View Ladies Boarding House', 'user' => $sophia, 'rating' => 5, 'comment' => 'Feels very safe with CCTV and gated entrance right along Masipit road.'],
            ['prop' => 'Masipit Campus View Ladies Boarding House', 'user' => $miguel, 'rating' => 4, 'comment' => 'Booked for my sister attending MinSU Calapan—clean rooms and organized house rules.'],
            ['prop' => 'Victoria Timber MinSU Boarding House', 'user' => $miguel, 'rating' => 5, 'comment' => 'Best value bedspacer near MinSU Victoria! Free purified drinking water saves us so much every week.'],
            ['prop' => 'Victoria Timber MinSU Boarding House', 'user' => $joshua, 'rating' => 4, 'comment' => 'Breezy hallways and spacious study desks for thesis nights.'],
            ['prop' => 'Pinamalayan Garden Shared Boarding', 'user' => $joshua, 'rating' => 5, 'comment' => 'Easy commute along Nautical Highway and clean privacy curtains in shared rooms.'],
            ['prop' => 'Pinamalayan Garden Shared Boarding', 'user' => $miguel, 'rating' => 4, 'comment' => 'Host Claire keeps the kitchen spotless and utilities transparent.'],
            ['prop' => 'Puerto Galera Bayview Boarding Residence', 'user' => $camille, 'rating' => 5, 'comment' => 'Solar backup kept lights and Wi-Fi working smoothly during windy evenings near Poblacion Pier.'],
            ['prop' => 'Naujan Town Commons Boarding House', 'user' => $camille, 'rating' => 5, 'comment' => 'Great community vibe and super easy ride north to Calapan City.'],
            ['prop' => 'Roxas Southern Harbor Gentlemen\'s Boarding', 'user' => $joshua, 'rating' => 5, 'comment' => 'Solid lockable cabinets and 5 minutes from Roxas port and market.'],
        ];

        foreach ($feedbackSeed as $fb) {
            if (!isset($createdProperties[$fb['prop']]) || !$fb['user']) {
                continue;
            }
            $propId = $createdProperties[$fb['prop']]->id;

            PropertyFeedback::firstOrCreate(
                ['property_id' => $propId, 'user_id' => $fb['user']->id],
                ['rating' => $fb['rating'], 'comment' => $fb['comment']]
            );

            Review::firstOrCreate(
                ['property_id' => $propId, 'user_id' => $fb['user']->id],
                ['rating' => $fb['rating'], 'comment' => $fb['comment']]
            );
        }

        // Seed Inquiries
        $inquiriesSeed = [
            [
                'prop' => 'Ibaba East Scholar\'s Boarding House',
                'user' => $sophia,
                'message' => 'Good day Kuya Marco! Available pa po ba ang solo boarding room for review season starting next month? Pwede po mag-ocular visit sa Calapan this Saturday?',
                'status' => 'responded',
            ],
            [
                'prop' => 'Masipit Campus View Ladies Boarding House',
                'user' => $camille,
                'message' => 'Hello! Checking if the remaining lower bunk in Masipit has its own electric fan outlet and wardrobe.',
                'status' => 'read',
            ],
            [
                'prop' => 'Victoria Timber MinSU Boarding House',
                'user' => $miguel,
                'message' => 'Hi Ma\'am Claire, pwede po bang mag-reserve ng two bedspace slots malapit sa MinSU Victoria starting Monday?',
                'status' => 'new',
            ],
            [
                'prop' => 'Roxas Southern Harbor Gentlemen\'s Boarding',
                'user' => $joshua,
                'message' => 'Hi! May open bunk pa ba this semester malapit sa Bagumbayan / Dangay port?',
                'status' => 'new',
            ],
        ];

        foreach ($inquiriesSeed as $inq) {
            if (!isset($createdProperties[$inq['prop']]) || !$inq['user']) {
                continue;
            }
            Inquiry::firstOrCreate(
                [
                    'property_id' => $createdProperties[$inq['prop']]->id,
                    'user_id' => $inq['user']->id,
                ],
                [
                    'message' => $inq['message'],
                    'status' => $inq['status'],
                ]
            );
        }

        // Seed realistic boarder-host chat conversations in Oriental Mindoro
        $calapanProp = $createdProperties['Ibaba East Scholar\'s Boarding House'] ?? null;
        $masipitProp = $createdProperties['Masipit Campus View Ladies Boarding House'] ?? null;
        $victoriaProp = $createdProperties['Victoria Timber MinSU Boarding House'] ?? null;

        if ($calapanProp && $sophia && $marco) {
            $thread1 = [
                [$sophia->id, $marco->id, 'Hi Kuya Marco! Nakita ko ang Ibaba East Scholar\'s Boarding House sa MindoroStay—malakas po ba Wi-Fi signal inside Room 2?', true],
                [$marco->id, $sophia->id, 'Hello Sophia! Yes, fiber mesh covers every room cleanly and ORMECO power line is backed by solar lobby lights.', true],
                [$sophia->id, $marco->id, 'Pwede po akong dumaan on Saturday 2:00 PM galing Naujan para makita ang room?', true],
                [$marco->id, $sophia->id, 'Sige po, I penciled you in for Saturday 2:00 PM. Walk-in from J.P. Rizal St corner Ibaba East chapel.', false],
            ];
            foreach ($thread1 as [$senderId, $receiverId, $content, $isRead]) {
                Message::firstOrCreate([
                    'property_id' => $calapanProp->id,
                    'user_id' => $senderId,
                    'receiver_id' => $receiverId,
                    'content' => $content,
                ], ['is_read' => $isRead]);
            }
        }

        if ($masipitProp && $camille && $marco) {
            $thread2 = [
                [$camille->id, $marco->id, 'Hi Kuya Marco, walking distance po ba ang Masipit Ladies Boarding sa jeepney route going to Capitol?', false],
            ];
            foreach ($thread2 as [$senderId, $receiverId, $content, $isRead]) {
                Message::firstOrCreate([
                    'property_id' => $masipitProp->id,
                    'user_id' => $senderId,
                    'receiver_id' => $receiverId,
                    'content' => $content,
                ], ['is_read' => $isRead]);
            }
        }

        if ($victoriaProp && $miguel && $claire) {
            $thread3 = [
                [$miguel->id, $claire->id, 'Hello Ma\'am Claire, may shaded parking po ba para sa motor at bike sa Victoria boarding house?', true],
                [$claire->id, $miguel->id, 'Hi Miguel! Yes, gated roofed garage sa loob with CCTV along Nautical Highway.', false],
            ];
            foreach ($thread3 as [$senderId, $receiverId, $content, $isRead]) {
                Message::firstOrCreate([
                    'property_id' => $victoriaProp->id,
                    'user_id' => $senderId,
                    'receiver_id' => $receiverId,
                    'content' => $content,
                ], ['is_read' => $isRead]);
            }
        }
    }
}
