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
            [
                'name' => 'Phones & Electronics',
                'icon' => 'smartphone',
                'accent_color' => '#1C6E8C',
                'subcategories' => ['Smartphones', 'Laptops', 'Accessories', 'Gaming'],
            ],
            [
                'name' => 'Cars & Transport',
                'icon' => 'car-front',
                'accent_color' => '#B85C38',
                'subcategories' => ['Cars', 'Bikes', 'Parts', 'Taxi & Shuttle'],
            ],
            [
                'name' => 'Home & Furniture',
                'icon' => 'house-door',
                'accent_color' => '#4D7C0F',
                'subcategories' => ['Furniture', 'Appliances', 'Decor', 'Rooms to Rent'],
            ],
            [
                'name' => 'Fashion & Beauty',
                'icon' => 'bag',
                'accent_color' => '#9D4EDD',
                'subcategories' => ['Clothing', 'Shoes', 'Jewelry', 'Beauty'],
            ],
            [
                'name' => 'Jobs & Services',
                'icon' => 'briefcase',
                'accent_color' => '#C2410C',
                'subcategories' => ['Jobs', 'Cleaning', 'Repairs', 'Transport'],
            ],
            [
                'name' => 'Community & Business',
                'icon' => 'people',
                'accent_color' => '#0F766E',
                'subcategories' => ['Businesses', 'Church & Events', 'Classes', 'Announcements'],
            ],
        ];

        foreach ($categories as $index => $payload) {
            $category = Category::query()->updateOrCreate(
                ['slug' => Str::slug($payload['name'])],
                [
                    'name' => $payload['name'],
                    'description' => 'Premium marketplace offers from the Congolese community in South Africa.',
                    'icon' => $payload['icon'],
                    'accent_color' => $payload['accent_color'],
                    'sort_order' => $index + 1,
                    'is_featured' => true,
                ],
            );

            foreach ($payload['subcategories'] as $subIndex => $subcategoryName) {
                Subcategory::query()->updateOrCreate(
                    ['slug' => Str::slug($subcategoryName)],
                    [
                        'category_id' => $category->id,
                        'name' => $subcategoryName,
                        'description' => 'Browse trusted community listings in '.$subcategoryName.'.',
                        'sort_order' => $subIndex + 1,
                        'is_featured' => $subIndex < 2,
                    ],
                );
            }
        }
    }
}
