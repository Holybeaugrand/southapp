<?php

namespace Database\Seeders;

use App\Models\Business;
use App\Models\BusinessCategory;
use App\Models\City;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class BusinessSeeder extends Seeder
{
    public function run(): void
    {
        // Seed categories first
        foreach (BusinessCategory::defaultCategories() as $cat) {
            BusinessCategory::firstOrCreate(['slug' => $cat['slug']], $cat);
        }
        $this->command->info('Business categories seeded.');

        $users = User::all();
        if ($users->isEmpty()) {
            $this->command->warn('No users found. Skipping business seeding.');
            return;
        }

        $cities = City::where('is_active', true)->pluck('id')->toArray();
        $categories = BusinessCategory::pluck('id', 'slug')->toArray();

        $businesses = [
            [
                'name' => "Mama Esther's Kitchen",
                'category' => 'food-restaurant',
                'short_description' => 'Authentic Congolese cuisine made with love',
                'description' => "We serve the best Congolese food in Johannesburg. From pondu to fufu, our dishes are prepared fresh daily using traditional recipes passed down through generations.\n\nOur menu includes:\n- Pondu (Cassava Leaves)\n- Fufu & Sauce\n- Grilled Fish & Chicken\n- Makemba (Plantain)\n- Fresh Juices\n\nCatering available for events!",
                'phone' => '081 234 5678',
                'whatsapp' => '081 234 5678',
                'operating_hours' => 'Mon–Sat: 10am–9pm, Sun: 12pm–6pm',
                'address' => 'Yeoville, Johannesburg',
                'is_featured' => true,
                'is_verified' => true,
            ],
            [
                'name' => 'Beau Braids Studio',
                'category' => 'beauty-hair',
                'short_description' => 'Professional braiding, weaves & natural hair care',
                'description' => "Professional hair braiding studio specializing in all styles of African braids, weaves, and natural hair care.\n\nServices:\n- Box Braids\n- Cornrows\n- Knotless Braids\n- Crochet Styles\n- Natural Hair Treatment\n- Locs Maintenance\n\nBook your appointment via WhatsApp!",
                'phone' => '072 345 6789',
                'whatsapp' => '072 345 6789',
                'operating_hours' => 'Mon–Sat: 8am–7pm',
                'address' => 'Hillbrow, Johannesburg',
                'instagram' => 'https://instagram.com/beaubraids',
                'is_featured' => true,
            ],
            [
                'name' => 'Congo Tech Repairs',
                'category' => 'technology-phones',
                'short_description' => 'Phone & laptop repairs, accessories, and unlocking',
                'description' => "Fast and affordable phone and laptop repairs. We fix all brands including iPhone, Samsung, Huawei, and more.\n\nServices:\n- Screen Replacement\n- Battery Replacement\n- Software Issues\n- Phone Unlocking\n- Laptop Repairs\n- Accessories & Cases\n\nSame-day repair for most issues!",
                'phone' => '063 456 7890',
                'whatsapp' => '063 456 7890',
                'email' => 'info@congotechrepairs.co.za',
                'operating_hours' => 'Mon–Fri: 9am–6pm, Sat: 9am–2pm',
                'address' => 'Pretoria CBD',
                'is_featured' => true,
                'is_verified' => true,
            ],
            [
                'name' => 'Kinshasa Fashion House',
                'category' => 'fashion-clothing',
                'short_description' => 'African fashion, tailoring & imported Congolese clothing',
                'description' => "Your one-stop shop for African fashion. We offer custom tailoring, ready-to-wear African outfits, and imported clothing from Kinshasa.\n\nWe specialize in:\n- Custom African Suits\n- Kitenge / Wax Print Outfits\n- Wedding Attire\n- Kids African Wear\n- Accessories & Shoes",
                'phone' => '084 567 8901',
                'whatsapp' => '084 567 8901',
                'operating_hours' => 'Mon–Sat: 9am–6pm',
                'address' => 'Marabastad, Pretoria',
                'facebook' => 'https://facebook.com/kinshasafashion',
                'instagram' => 'https://instagram.com/kinshasafashion',
            ],
            [
                'name' => 'SafeRide Transport',
                'category' => 'transport-logistics',
                'short_description' => 'Reliable transport, moving & courier services',
                'description' => "Need to move? We provide safe and reliable transport services across Gauteng.\n\nServices:\n- Furniture Moving\n- Airport Transfers\n- Courier / Package Delivery\n- Event Transport\n- Long Distance Moves\n\nAffordable rates, professional service.",
                'phone' => '076 678 9012',
                'whatsapp' => '076 678 9012',
                'operating_hours' => 'Mon–Sun: 6am–10pm',
                'address' => 'Johannesburg, Gauteng',
            ],
            [
                'name' => 'Lingala Tutors',
                'category' => 'education-tutoring',
                'short_description' => 'Language classes, homework help & exam preparation',
                'description' => "Education and tutoring services for the community.\n\nOfferings:\n- French & Lingala Classes\n- Maths & Science Tutoring\n- Matric Exam Preparation\n- Computer Literacy\n- English for Beginners\n\nGroup and private sessions available.",
                'phone' => '065 789 0123',
                'whatsapp' => '065 789 0123',
                'email' => 'learn@lingalatutors.co.za',
                'operating_hours' => 'Mon–Fri: 2pm–8pm, Sat: 9am–1pm',
                'address' => 'Sunnyside, Pretoria',
                'is_verified' => true,
            ],
            [
                'name' => 'DJ Fally Events',
                'category' => 'events-entertainment',
                'short_description' => 'DJ, MC, sound hire & event planning',
                'description' => "Make your event unforgettable! We provide complete event entertainment solutions.\n\nServices:\n- Professional DJ & MC\n- Sound & Lighting Hire\n- Event Planning & Coordination\n- Photography & Videography\n- Décor Setup\n\nWeddings, birthdays, parties, corporate events — we do it all!",
                'phone' => '071 890 1234',
                'whatsapp' => '071 890 1234',
                'instagram' => 'https://instagram.com/djfallyevents',
                'tiktok' => 'https://tiktok.com/@djfallyevents',
                'is_featured' => true,
            ],
            [
                'name' => 'Amani Home Services',
                'category' => 'home-services',
                'short_description' => 'Plumbing, electrical, painting & handyman work',
                'description' => "Reliable home services you can trust.\n\nWe offer:\n- Plumbing & Drain Cleaning\n- Electrical Work\n- Painting & Plastering\n- Furniture Assembly\n- General Handyman Services\n\nFree quotes. Same-day service for emergencies.",
                'phone' => '082 901 2345',
                'whatsapp' => '082 901 2345',
                'operating_hours' => 'Mon–Sat: 7am–6pm',
                'address' => 'Johannesburg & Surrounding Areas',
            ],
        ];

        foreach ($businesses as $i => $biz) {
            $user = $users->random();
            $catSlug = $biz['category'];
            unset($biz['category']);

            Business::create(array_merge($biz, [
                'user_id' => $user->id,
                'business_category_id' => $categories[$catSlug] ?? null,
                'city_id' => ! empty($cities) ? $cities[array_rand($cities)] : null,
                'slug' => Str::slug($biz['name']) . '-' . Str::random(5),
                'status' => 'active',
            ]));
        }

        $this->command->info(count($businesses) . ' demo businesses created.');
    }
}
