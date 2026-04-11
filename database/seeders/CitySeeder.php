<?php

namespace Database\Seeders;

use App\Models\City;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CitySeeder extends Seeder
{
    public function run(): void
    {
        $cities = [
            ['Johannesburg', 'Gauteng'],
            ['Pretoria', 'Gauteng'],
            ['Midrand', 'Gauteng'],
            ['Centurion', 'Gauteng'],
            ['Cape Town', 'Western Cape'],
            ['Durban', 'KwaZulu-Natal'],
            ['Polokwane', 'Limpopo'],
            ['Bloemfontein', 'Free State'],
        ];

        foreach ($cities as $index => [$name, $province]) {
            City::query()->updateOrCreate(
                ['slug' => Str::slug($name)],
                [
                    'name' => $name,
                    'province' => $province,
                    'country' => 'South Africa',
                    'sort_order' => $index + 1,
                    'is_featured' => $index < 6,
                ],
            );
        }
    }
}
