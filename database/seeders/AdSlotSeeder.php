<?php

namespace Database\Seeders;

use App\Models\AdSlot;
use Illuminate\Database\Seeder;

class AdSlotSeeder extends Seeder
{
    public function run(): void
    {
        $slots = [
            [
                'name' => 'Homepage Hero Banner',
                'code' => 'home-hero',
                'page' => 'home',
                'position' => 'hero',
                'description' => 'Large banner at the top of the homepage',
                'type' => 'hero',
                'max_ads' => 1,
                'allow_rotation' => true,
                'status' => 'active',
            ],
            [
                'name' => 'Homepage Featured Sponsor',
                'code' => 'home-featured',
                'page' => 'home',
                'position' => 'featured',
                'description' => 'Featured business card on homepage',
                'type' => 'card',
                'max_ads' => 3,
                'allow_rotation' => false,
                'status' => 'active',
            ],
            [
                'name' => 'Homepage Inline Banner',
                'code' => 'home-inline',
                'page' => 'home',
                'position' => 'inline',
                'description' => 'Banner between content sections on homepage',
                'type' => 'banner',
                'max_ads' => 1,
                'allow_rotation' => true,
                'status' => 'active',
            ],
            [
                'name' => 'Listings Page Top Banner',
                'code' => 'listings-top',
                'page' => 'listings',
                'position' => 'top',
                'description' => 'Banner at the top of listings page',
                'type' => 'banner',
                'max_ads' => 1,
                'allow_rotation' => true,
                'status' => 'active',
            ],
            [
                'name' => 'Listings Sidebar',
                'code' => 'listings-sidebar',
                'page' => 'listings',
                'position' => 'sidebar',
                'description' => 'Sidebar ad on listings page',
                'type' => 'sidebar',
                'max_ads' => 2,
                'allow_rotation' => false,
                'status' => 'active',
            ],
            [
                'name' => 'Listing Detail Inline',
                'code' => 'listing-detail-inline',
                'page' => 'listing-detail',
                'position' => 'inline',
                'description' => 'Banner within listing detail page',
                'type' => 'inline',
                'max_ads' => 1,
                'allow_rotation' => true,
                'status' => 'active',
            ],
            [
                'name' => 'Search Results Sponsored',
                'code' => 'search-sponsored',
                'page' => 'search',
                'position' => 'sponsored',
                'description' => 'Sponsored listing in search results',
                'type' => 'sponsored',
                'max_ads' => 3,
                'allow_rotation' => false,
                'status' => 'active',
            ],
            [
                'name' => 'Category Page Banner',
                'code' => 'category-banner',
                'page' => 'category',
                'position' => 'top',
                'description' => 'Banner on category pages',
                'type' => 'banner',
                'max_ads' => 1,
                'allow_rotation' => true,
                'status' => 'active',
            ],
            [
                'name' => 'Footer Promotional',
                'code' => 'footer-promo',
                'page' => 'all',
                'position' => 'footer',
                'description' => 'Promotional banner in footer across all pages',
                'type' => 'footer',
                'max_ads' => 1,
                'allow_rotation' => true,
                'status' => 'active',
            ],
            [
                'name' => 'Dashboard Widget',
                'code' => 'dashboard-widget',
                'page' => 'dashboard',
                'position' => 'widget',
                'description' => 'Small promotional widget on user dashboard',
                'type' => 'card',
                'max_ads' => 1,
                'allow_rotation' => true,
                'status' => 'active',
            ],
        ];

        foreach ($slots as $slot) {
            AdSlot::updateOrCreate(
                ['code' => $slot['code']],
                $slot
            );
        }

        $this->command->info('Ad slots seeded successfully');
    }
}
