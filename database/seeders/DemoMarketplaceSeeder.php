<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\City;
use App\Models\Listing;
use App\Models\SellerProfile;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DemoMarketplaceSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            CategorySeeder::class,
            CitySeeder::class,
            BannerSeeder::class,
        ]);

        $johannesburg = City::query()->where('slug', 'johannesburg')->firstOrFail();
        $capeTown = City::query()->where('slug', 'cape-town')->firstOrFail();

        User::query()->updateOrCreate(
            ['email' => 'admin@southapp.local'],
            [
                'name' => 'SouthApp Admin',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'city_id' => $johannesburg->id,
                'phone_number' => '0600000001',
                'whatsapp_number' => '0600000001',
            ],
        );

        $sellerA = User::query()->updateOrCreate(
            ['email' => 'grace@southapp.local'],
            [
                'name' => 'Grace Mukendi',
                'password' => Hash::make('password'),
                'city_id' => $johannesburg->id,
                'phone_number' => '0711111111',
                'whatsapp_number' => '0711111111',
                'bio' => 'Trusted community seller for family essentials and tech.',
            ],
        );

        $sellerB = User::query()->updateOrCreate(
            ['email' => 'patrice@southapp.local'],
            [
                'name' => 'Patrice Ilunga',
                'password' => Hash::make('password'),
                'city_id' => $capeTown->id,
                'phone_number' => '0722222222',
                'whatsapp_number' => '0722222222',
                'bio' => 'Helping Congolese newcomers find quality local deals.',
            ],
        );

        foreach ([
            [$sellerA, $johannesburg, 'grace-mukendi', 'Grace Mukendi', 'Fast replies on WhatsApp.'],
            [$sellerB, $capeTown, 'patrice-ilunga', 'Patrice Ilunga', 'Reliable seller with curated quality items.'],
        ] as [$user, $city, $slug, $displayName, $headline]) {
            SellerProfile::query()->updateOrCreate(
                ['user_id' => $user->id],
                [
                    'city_id' => $city->id,
                    'slug' => $slug,
                    'display_name' => $displayName,
                    'headline' => $headline,
                    'about' => 'Community-first seller profile built for trust, clarity, and quick contact.',
                    'whatsapp_number' => $user->whatsapp_number,
                    'phone_number' => $user->phone_number,
                    'preferred_contact_method' => 'whatsapp',
                    'is_verified' => true,
                    'is_trusted' => true,
                    'show_phone' => true,
                    'response_time_label' => 'Usually replies within 20 minutes',
                    'joined_community_at' => now()->subMonths(8),
                ],
            );
        }

        $categories = Category::query()->pluck('id', 'slug');

        $listings = [
            [
                'user' => $sellerA,
                'category' => 'phones-electronics',
                'title' => 'iPhone 13 128GB in excellent condition',
                'description' => 'Clean device, battery health still strong, charger included and ready for meetup in Johannesburg.',
                'price' => 10999,
                'condition' => 'Used - Like New',
                'city_id' => $johannesburg->id,
                'is_featured' => true,
            ],
            [
                'user' => $sellerA,
                'category' => 'home-furniture',
                'title' => 'Compact sofa set for apartment living',
                'description' => 'Comfortable two-piece set with neutral fabric that suits modern apartments and small lounges.',
                'price' => 4500,
                'condition' => 'Used - Good',
                'city_id' => $johannesburg->id,
                'is_featured' => true,
            ],
            [
                'user' => $sellerB,
                'category' => 'jobs-services',
                'title' => 'Airport shuttle service for community travel',
                'description' => 'Safe and punctual shuttle service for airport runs, events, and family transport in Cape Town.',
                'price' => 350,
                'condition' => 'Service',
                'city_id' => $capeTown->id,
                'is_featured' => false,
            ],
            [
                'user' => $sellerB,
                'category' => 'fashion-beauty',
                'title' => 'Premium tailored suit for celebrations',
                'description' => 'Elegant tailored suit in deep navy with minimal wear. Ideal for weddings and formal church events.',
                'price' => 2800,
                'condition' => 'Used - Good',
                'city_id' => $capeTown->id,
                'is_featured' => false,
            ],
        ];

        foreach ($listings as $payload) {
            Listing::query()->updateOrCreate(
                ['slug' => Str::slug($payload['title'])],
                [
                    'user_id' => $payload['user']->id,
                    'category_id' => $categories[$payload['category']],
                    'city_id' => $payload['city_id'],
                    'title' => $payload['title'],
                    'description' => $payload['description'],
                    'price' => $payload['price'],
                    'condition' => $payload['condition'],
                    'status' => 'published',
                    'allow_whatsapp' => true,
                    'allow_call' => true,
                    'allow_inquiry' => true,
                    'whatsapp_number' => $payload['user']->whatsapp_number,
                    'phone_number' => $payload['user']->phone_number,
                    'preferred_contact_method' => 'whatsapp',
                    'views_count' => random_int(18, 180),
                    'is_featured' => $payload['is_featured'],
                    'is_promoted' => $payload['is_featured'],
                    'published_at' => now()->subDays(random_int(1, 12)),
                    'approved_at' => now()->subDays(random_int(1, 12)),
                    'last_refreshed_at' => now()->subHours(random_int(3, 24)),
                ],
            );
        }
    }
}
