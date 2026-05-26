<?php

namespace Database\Seeders;

use App\Models\Listing;
use App\Models\ListingImage;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DemoListingSeeder extends Seeder
{
    public function run(): void
    {
        $listings = [
            ['title' => 'iPhone 15 Pro Max 256GB', 'cat' => 2, 'sub' => 6, 'price' => 18500, 'condition' => 'like_new', 'desc' => 'Excellent condition iPhone 15 Pro Max. Natural Titanium. Comes with original box, charger, and case. Battery health 97%.'],
            ['title' => 'Samsung Galaxy S24 Ultra', 'cat' => 2, 'sub' => 6, 'price' => 16000, 'condition' => 'new', 'desc' => 'Brand new sealed Samsung Galaxy S24 Ultra 256GB. Titanium Black. Full warranty included.'],
            ['title' => 'MacBook Air M2 2023', 'cat' => 2, 'sub' => 7, 'price' => 15500, 'condition' => 'good', 'desc' => 'MacBook Air M2, 8GB RAM, 256GB SSD. Midnight color. Lightly used, great for work and study.'],
            ['title' => 'Toyota Corolla 2019 1.8', 'cat' => 1, 'sub' => 1, 'price' => 195000, 'condition' => 'good', 'desc' => 'Well-maintained Toyota Corolla 2019. 65,000km. Full service history. New tyres.'],
            ['title' => 'Genuine Leather Jacket - Large', 'cat' => 3, 'sub' => 11, 'price' => 1200, 'condition' => 'new', 'desc' => 'Premium genuine leather jacket. Size Large. Brand new with tags. Perfect for winter.'],
            ['title' => '3-Seater Sofa - Grey Modern', 'cat' => 4, 'sub' => 16, 'price' => 4500, 'condition' => 'like_new', 'desc' => 'Beautiful modern grey 3-seater sofa. Barely used. No stains or tears. Collection from Sandton.'],
            ['title' => 'PlayStation 5 + 3 Games Bundle', 'cat' => 2, 'sub' => 10, 'price' => 8500, 'condition' => 'good', 'desc' => 'PS5 Disc Edition with 2 controllers and 3 games (FIFA 25, God of War, Spider-Man 2).'],
            ['title' => 'Nike Air Jordan 1 Retro High', 'cat' => 3, 'sub' => 13, 'price' => 3200, 'condition' => 'new', 'desc' => 'Brand new Nike Air Jordan 1 Retro High. Size 10 US. Authentic with receipt.'],
            ['title' => 'Professional Hair Braiding Services', 'cat' => 7, 'sub' => 31, 'price' => 350, 'condition' => 'new', 'desc' => 'Professional hair braiding at affordable prices. Box braids, cornrows, twists, and more. Mobile service available in Johannesburg.'],
            ['title' => 'Congolese Food Catering', 'cat' => 8, 'sub' => 37, 'price' => 150, 'condition' => 'new', 'desc' => 'Authentic Congolese food for all events. Pondu, fufu, makemba, grilled fish, and more. Contact for menu and pricing.'],
            ['title' => 'LG 55" Smart TV 4K UHD', 'cat' => 2, 'sub' => 8, 'price' => 6800, 'condition' => 'like_new', 'desc' => 'LG 55 inch 4K Smart TV. WebOS. Netflix, YouTube built-in. With wall mount and remote.'],
            ['title' => 'Baby Stroller - Joie Chrome', 'cat' => 10, 'sub' => 43, 'price' => 2800, 'condition' => 'good', 'desc' => 'Joie Chrome stroller in excellent condition. Includes rain cover and carry bag.'],
        ];

        foreach ($listings as $i => $item) {
            Listing::create([
                'user_id' => 2,
                'category_id' => $item['cat'],
                'subcategory_id' => $item['sub'],
                'city_id' => rand(1, 5),
                'title' => $item['title'],
                'slug' => Str::slug($item['title']) . '-' . ($i + 1),
                'description' => $item['desc'],
                'price' => $item['price'],
                'condition' => $item['condition'],
                'status' => 'active',
                'is_featured' => $i < 4,
                'contact_whatsapp' => '0812345678',
                'contact_phone' => '0812345678',
                'published_at' => now()->subDays(rand(0, 14)),
            ]);
        }
    }
}
