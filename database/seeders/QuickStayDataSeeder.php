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
                'title' => 'Uptown Parkview Sunlit Studio',
                'property_type' => 'Studio',
                'address' => '9th Ave cor. 36th St, Bonifacio Global City, Taguig',
                'city' => 'Taguig',
                'price' => 18500.00,
                'capacity' => 2,
                'available_rooms' => 2,
                'latitude' => 14.5567000,
                'longitude' => 121.0535000,
                'status' => 'available',
                'is_verified' => true,
                'is_featured' => true,
                'image_url' => '/images/properties/studio-bgc.jpg',
                'amenities' => ['Wi-Fi 200Mbps', 'Inverter AC', 'Work Desk', 'En-suite Bath', '24/7 Security', 'Kitchenette'],
                'rules' => 'Quiet hours after 10:30 PM. Visitors allowed until 9:00 PM with lobby ID log. Non-smoking unit.',
                'description' => 'Corner studio flooded with morning light overlooking BGC greenery. Designed for remote workers and young professionals with an ergonomic oak desk, fiber broadband, inverter air conditioning, and keyless smart lock access.',
                'gallery' => ['/images/properties/studio-bgc.jpg', '/images/properties/lounge-ortigas.jpg'],
                'roommates' => [],
            ],
            [
                'owner_id' => $marco->id,
                'title' => 'Salcedo Botanical Co-Living Suite',
                'property_type' => 'Co-Living Suite',
                'address' => '142 Leviste St, Salcedo Village, Makati City',
                'city' => 'Makati',
                'price' => 13500.00,
                'capacity' => 4,
                'available_rooms' => 1,
                'latitude' => 14.5594000,
                'longitude' => 121.0226000,
                'status' => 'partial',
                'is_verified' => true,
                'is_featured' => true,
                'image_url' => '/images/properties/coliving-makati.jpg',
                'amenities' => ['Wi-Fi 300Mbps', 'Weekly Housekeeping', 'Shared Chef Kitchen', 'Laundry Lounge', 'Air Conditioning', 'Biometric Entry'],
                'rules' => 'Shared kitchen clean-as-you-go policy. Pets not allowed. Minimum 3-month stay.',
                'description' => 'Boutique co-living floor in the heart of Salcedo Village, two blocks from Ayala Triangle and the Saturday Weekend Market. Includes private lockable bedroom suites with shared designer kitchen and lounge.',
                'gallery' => ['/images/properties/coliving-makati.jpg', '/images/properties/lounge-ortigas.jpg'],
                'roommates' => [
                    ['name' => 'Bea Navarro (UX Researcher)', 'status' => 'Active'],
                    ['name' => 'Carlo Medina (Product Manager)', 'status' => 'Active'],
                    ['name' => 'Tricia Sy (CPA)', 'status' => 'Active'],
                ],
            ],
            [
                'owner_id' => $claire->id,
                'title' => 'Katipunan Timber Mezzanine Loft',
                'property_type' => 'Loft',
                'address' => '28 Esteban Abada St, Loyola Heights, Quezon City',
                'city' => 'Quezon City',
                'price' => 11800.00,
                'capacity' => 2,
                'available_rooms' => 2,
                'latitude' => 14.6391000,
                'longitude' => 121.0734000,
                'status' => 'available',
                'is_verified' => true,
                'is_featured' => true,
                'image_url' => '/images/properties/loft-katipunan.jpg',
                'amenities' => ['Fiber Internet', 'Dedicated Study Nook', 'Air Conditioning', 'Bike Storage', 'CCTV', 'Water Included'],
                'rules' => 'Ideal for university students & grad researchers. Overnight guests require prior host notice.',
                'description' => 'Warm industrial-timber loft just a 4-minute walk to Ateneo and Katipunan LRT-2 station. Features an elevated sleeping mezzanine, full-width oak study station, and high natural daylight windows.',
                'gallery' => ['/images/properties/loft-katipunan.jpg', '/images/properties/condo-quezon.jpg'],
                'roommates' => [],
            ],
            [
                'owner_id' => $claire->id,
                'title' => 'Taft Scholars Private Pod Dormitory',
                'property_type' => 'Dormitory',
                'address' => '2415 Taft Avenue, Malate, Manila',
                'city' => 'Manila',
                'price' => 5800.00,
                'capacity' => 4,
                'available_rooms' => 2,
                'latitude' => 14.5653000,
                'longitude' => 120.9938000,
                'status' => 'partial',
                'is_verified' => true,
                'is_featured' => true,
                'image_url' => '/images/properties/dorm-taft.jpg',
                'amenities' => ['Private Curtain Pods', 'Individual Study Desk', 'Power & USB Outlets', '24/7 Guard', 'Wi-Fi 150Mbps', 'Pantry'],
                'rules' => 'Strict study-friendly quiet hours 10 PM – 7 AM. Curfew exempt with RFID keycard.',
                'description' => 'Thoughtfully crafted shared pod dormitory steps from De La Salle University and LRT Vito Cruz. Each resident gets an oak sleeping cabin with blackout privacy curtains, personal task lamp, lockable under-bed drawer, and dedicated study booth.',
                'gallery' => ['/images/properties/dorm-taft.jpg'],
                'roommates' => [
                    ['name' => 'Kevin Ong (MedTech Senior)', 'status' => 'Active'],
                    ['name' => 'Paolo Ramos (Civil Eng.)', 'status' => 'Active'],
                ],
            ],
            [
                'owner_id' => $rafael->id,
                'title' => 'IT Park Courtyard Tropical Residence',
                'property_type' => 'Private Room',
                'address' => '18 Salinas Drive, Lahug, Cebu City',
                'city' => 'Cebu City',
                'price' => 9800.00,
                'capacity' => 2,
                'available_rooms' => 3,
                'latitude' => 10.3304000,
                'longitude' => 123.9061000,
                'status' => 'available',
                'is_verified' => true,
                'is_featured' => true,
                'image_url' => '/images/properties/villa-cebu.jpg',
                'amenities' => ['Courtyard Garden', 'Private Balcony', 'Wi-Fi 200Mbps', 'Air Conditioning', 'Backup Generator', 'Housekeeping'],
                'rules' => 'Eco-friendly quiet residence. Conserve AC when out. No loud parties.',
                'description' => 'Serene tropical-modern boarding residence tucked 5 minutes from Cebu IT Park. Surrounded by lush greenery, reflecting courtyard pool, timber louvers, and breezy private balconies.',
                'gallery' => ['/images/properties/villa-cebu.jpg', '/images/properties/suite-pasig.jpg'],
                'roommates' => [],
            ],
            [
                'owner_id' => $marco->id,
                'title' => 'Ortigas Marble Commons Co-Working Residence',
                'property_type' => 'Co-Living Suite',
                'address' => 'Emerald Ave, Ortigas Center, Pasig City',
                'city' => 'Pasig',
                'price' => 12900.00,
                'capacity' => 6,
                'available_rooms' => 0,
                'latitude' => 14.5873000,
                'longitude' => 121.0617000,
                'status' => 'full',
                'is_verified' => true,
                'is_featured' => false,
                'image_url' => '/images/properties/lounge-ortigas.jpg',
                'amenities' => ['Co-Working Lounge', 'Dual-Fiber Redundancy', 'Espresso Bar', 'Gym Access', 'Air Conditioning', '24/7 Concierge'],
                'rules' => 'Co-working hall open 24/7 for residents. Conference calls in phone booths.',
                'description' => 'Executive co-living residence built around a sun-filled double-height co-working kitchen and lounge. Currently at full occupancy; join the inquiry waitlist for next month openings.',
                'gallery' => ['/images/properties/lounge-ortigas.jpg', '/images/properties/coliving-makati.jpg'],
                'roommates' => [
                    ['name' => 'Hannah Yu (Consultant)', 'status' => 'Active'],
                    ['name' => 'Andre Lim (Data Analyst)', 'status' => 'Active'],
                ],
            ],
            [
                'owner_id' => $claire->id,
                'title' => 'Vertis Minimalist North Condo Suite',
                'property_type' => 'Apartment',
                'address' => 'North Ave, Bagong Pag-asa, Quezon City',
                'city' => 'Quezon City',
                'price' => 15500.00,
                'capacity' => 2,
                'available_rooms' => 1,
                'latitude' => 14.6531000,
                'longitude' => 121.0345000,
                'status' => 'available',
                'is_verified' => true,
                'is_featured' => false,
                'image_url' => '/images/properties/condo-quezon.jpg',
                'amenities' => ['Balcony', 'Built-in Wardrobe', 'Wi-Fi 150Mbps', 'Swimming Pool', '24/7 Security', 'Washer & Dryer'],
                'rules' => 'Association dues included. 1-month advance, 1-month deposit.',
                'description' => 'Calm, linen-toned condo apartment adjacent to Trinoma and MRT North Avenue. Features floor-to-ceiling balcony doors, custom oak cabinetry, and hotel-grade mattress.',
                'gallery' => ['/images/properties/condo-quezon.jpg'],
                'roommates' => [],
            ],
            [
                'owner_id' => $rafael->id,
                'title' => 'Kapitolyo Sage Garden Balcony Suite',
                'property_type' => 'Studio',
                'address' => 'East Capitol Drive, Kapitolyo, Pasig City',
                'city' => 'Pasig',
                'price' => 14200.00,
                'capacity' => 2,
                'available_rooms' => 2,
                'latitude' => 14.5715000,
                'longitude' => 121.0598000,
                'status' => 'available',
                'is_verified' => false, // Pending admin approval in Admin Dashboard queue!
                'is_featured' => false,
                'image_url' => '/images/properties/suite-pasig.jpg',
                'amenities' => ['Private Balcony', 'Kitchenette', 'Wi-Fi 200Mbps', 'Pet Friendly (Small)', 'Air Conditioning', 'Smart Lock'],
                'rules' => 'Small indoor pets welcome upon registration. Keep balcony clean.',
                'description' => 'Newly renovated stone-and-sage studio with private kitchenette and plant-lined balcony in Kapitolyo food district, 8 minutes from BGC-Ortigas Link Bridge.',
                'gallery' => ['/images/properties/suite-pasig.jpg'],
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

        // Seed realistic feedbacks & reviews
        $feedbackSeed = [
            ['prop' => 'Uptown Parkview Sunlit Studio', 'user' => $sophia, 'rating' => 5, 'comment' => 'Morning light is incredible and the 200Mbps fiber handled all my video design critiques smoothly. Marco responds within minutes!'],
            ['prop' => 'Uptown Parkview Sunlit Studio', 'user' => $camille, 'rating' => 5, 'comment' => 'Spotless unit, super quiet at night, and walking distance to High Street cafes.'],
            ['prop' => 'Salcedo Botanical Co-Living Suite', 'user' => $sophia, 'rating' => 5, 'comment' => 'Loved the weekly housekeeping and friendly housemates. Saturday Market is literally around the corner.'],
            ['prop' => 'Salcedo Botanical Co-Living Suite', 'user' => $miguel, 'rating' => 4, 'comment' => 'Great kitchen setup and strong Wi-Fi. Shared fridge fills up fast on weekends, otherwise top tier!'],
            ['prop' => 'Katipunan Timber Mezzanine Loft', 'user' => $miguel, 'rating' => 5, 'comment' => 'The mezzanine gives so much separation between study and sleep space. Claire was super helpful during move-in.'],
            ['prop' => 'Katipunan Timber Mezzanine Loft', 'user' => $joshua, 'rating' => 4, 'comment' => 'Bright natural light and zero noise from Esteban Abada.'],
            ['prop' => 'Taft Scholars Private Pod Dormitory', 'user' => $joshua, 'rating' => 5, 'comment' => 'Best dorm setup on Taft—having real wood privacy curtains and individual desks makes board review effortless.'],
            ['prop' => 'Taft Scholars Private Pod Dormitory', 'user' => $miguel, 'rating' => 4, 'comment' => 'Clean restrooms and strict quiet hours actually respected by everyone.'],
            ['prop' => 'IT Park Courtyard Tropical Residence', 'user' => $camille, 'rating' => 5, 'comment' => 'Feels like a boutique resort while being 5 minutes away from IT Park offices. Backup generator worked great.'],
            ['prop' => 'Ortigas Marble Commons Co-Working Residence', 'user' => $camille, 'rating' => 5, 'comment' => 'The co-working lounge saved me so many coffee shop trips.'],
            ['prop' => 'Vertis Minimalist North Condo Suite', 'user' => $sophia, 'rating' => 4, 'comment' => 'Very peaceful balcony view and super convenient access to MRT North Ave.'],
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
                'prop' => 'Uptown Parkview Sunlit Studio',
                'user' => $sophia,
                'message' => 'Hi Marco! Is this studio available for a 12-month lease starting January 5? Would love to schedule a viewing this Saturday.',
                'status' => 'responded',
            ],
            [
                'prop' => 'Salcedo Botanical Co-Living Suite',
                'user' => $camille,
                'message' => 'Hello! Checking if the remaining private room includes a dedicated work desk and wardrobe.',
                'status' => 'read',
            ],
            [
                'prop' => 'Katipunan Timber Mezzanine Loft',
                'user' => $miguel,
                'message' => 'Good day Ms. Claire, can I visit the loft tomorrow afternoon around 3 PM? Bringing one roommate candidate.',
                'status' => 'new',
            ],
            [
                'prop' => 'Taft Scholars Private Pod Dormitory',
                'user' => $joshua,
                'message' => 'Hi! Are lower-bunk pods still available for the upcoming semester?',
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

        // Seed realistic chat messages between renters and owners
        $bgcProp = $createdProperties['Uptown Parkview Sunlit Studio'] ?? null;
        $salcedoProp = $createdProperties['Salcedo Botanical Co-Living Suite'] ?? null;
        $loftProp = $createdProperties['Katipunan Timber Mezzanine Loft'] ?? null;

        if ($bgcProp && $sophia && $marco) {
            $thread1 = [
                [$sophia->id, $marco->id, 'Hi Marco! I saw Uptown Parkview Sunlit Studio on QuickStay—is the 200Mbps fiber already active?', true],
                [$marco->id, $sophia->id, 'Hi Sophia! Yes, fiber is installed and included in the monthly rate. Would you like to tour it this weekend?', true],
                [$sophia->id, $marco->id, 'Saturday at 2:00 PM works great for me! Also, are utility meters separate?', true],
                [$marco->id, $sophia->id, 'Perfect, I have penciled you in for Saturday 2 PM. Electricity and water are sub-metered at Meralco/Manila Water rates.', false],
            ];
            foreach ($thread1 as [$senderId, $receiverId, $content, $isRead]) {
                Message::firstOrCreate([
                    'property_id' => $bgcProp->id,
                    'user_id' => $senderId,
                    'receiver_id' => $receiverId,
                    'content' => $content,
                ], ['is_read' => $isRead]);
            }
        }

        if ($salcedoProp && $camille && $marco) {
            $thread2 = [
                [$camille->id, $marco->id, 'Hi Marco, is the last Salcedo Co-Living room near the courtyard side?', false],
            ];
            foreach ($thread2 as [$senderId, $receiverId, $content, $isRead]) {
                Message::firstOrCreate([
                    'property_id' => $salcedoProp->id,
                    'user_id' => $senderId,
                    'receiver_id' => $receiverId,
                    'content' => $content,
                ], ['is_read' => $isRead]);
            }
        }

        if ($loftProp && $miguel && $claire) {
            $thread3 = [
                [$miguel->id, $claire->id, 'Hello Ms. Claire, is parking available for a bicycle at Katipunan Timber Mezzanine Loft?', true],
                [$claire->id, $miguel->id, 'Hi Miguel! Yes, we have covered indoor bike racks by the ground-floor lobby with CCTV coverage.', false],
            ];
            foreach ($thread3 as [$senderId, $receiverId, $content, $isRead]) {
                Message::firstOrCreate([
                    'property_id' => $loftProp->id,
                    'user_id' => $senderId,
                    'receiver_id' => $receiverId,
                    'content' => $content,
                ], ['is_read' => $isRead]);
            }
        }
    }
}
