<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Subcategory;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['name' => 'Vehicles', 'icon' => 'bi-car-front', 'subs' => ['Cars', 'Motorcycles', 'Trucks', 'Parts & Accessories']],
            ['name' => 'Electronics', 'icon' => 'bi-laptop', 'subs' => ['Phones & Tablets', 'Computers', 'TVs & Audio', 'Cameras', 'Gaming']],
            ['name' => 'Fashion', 'icon' => 'bi-bag', 'subs' => ['Men\'s Clothing', 'Women\'s Clothing', 'Shoes', 'Accessories', 'Bags']],
            ['name' => 'Home & Garden', 'icon' => 'bi-house', 'subs' => ['Furniture', 'Appliances', 'Decor', 'Kitchen', 'Garden']],
            ['name' => 'Property', 'icon' => 'bi-building', 'subs' => ['Apartments', 'Houses', 'Rooms', 'Commercial', 'Land']],
            ['name' => 'Jobs', 'icon' => 'bi-briefcase', 'subs' => ['Full-Time', 'Part-Time', 'Freelance', 'Internships']],
            ['name' => 'Services', 'icon' => 'bi-tools', 'subs' => ['Beauty & Health', 'Repairs', 'Transport', 'Events', 'Tutoring']],
            ['name' => 'Food & Drinks', 'icon' => 'bi-cup-hot', 'subs' => ['Congolese Food', 'Catering', 'Groceries', 'Drinks']],
            ['name' => 'Health & Beauty', 'icon' => 'bi-heart-pulse', 'subs' => ['Skincare', 'Hair Products', 'Supplements', 'Fitness']],
            ['name' => 'Kids & Baby', 'icon' => 'bi-balloon', 'subs' => ['Clothing', 'Toys', 'Strollers', 'Feeding']],
            ['name' => 'Sports & Leisure', 'icon' => 'bi-dribbble', 'subs' => ['Sports Equipment', 'Gym', 'Outdoor', 'Musical Instruments']],
            ['name' => 'Other', 'icon' => 'bi-grid', 'subs' => ['General', 'Books', 'Collectibles', 'Free Stuff']],
        ];

        foreach ($categories as $i => $cat) {
            $category = Category::create([
                'name' => $cat['name'],
                'slug' => Str::slug($cat['name']),
                'icon' => $cat['icon'],
                'sort_order' => $i,
                'is_active' => true,
            ]);

            foreach ($cat['subs'] as $j => $sub) {
                Subcategory::create([
                    'category_id' => $category->id,
                    'name' => $sub,
                    'slug' => Str::slug($cat['name'] . '-' . $sub),
                    'sort_order' => $j,
                    'is_active' => true,
                ]);
            }
        }
    }
}
