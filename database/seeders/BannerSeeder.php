<?php

namespace Database\Seeders;

use App\Models\Banner;
use Illuminate\Database\Seeder;

class BannerSeeder extends Seeder
{
    public function run(): void
    {
        $banners = [
            [
                'title' => 'Buy and sell with confidence',
                'subtitle' => 'A polished community marketplace built for Congolese families and businesses across South Africa.',
                'badge' => 'Trusted community',
                'cta_label' => 'Post a listing',
                'cta_url' => '/sell',
                'placement' => 'homepage',
                'sort_order' => 1,
            ],
            [
                'title' => 'Featured local sellers',
                'subtitle' => 'Discover quality items, services, and opportunities near you.',
                'badge' => 'Curated',
                'cta_label' => 'Browse categories',
                'cta_url' => '/categories',
                'placement' => 'homepage',
                'sort_order' => 2,
            ],
        ];

        foreach ($banners as $banner) {
            Banner::query()->updateOrCreate(
                ['title' => $banner['title']],
                $banner + ['is_active' => true],
            );
        }
    }
}
