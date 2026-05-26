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
            ['name' => 'Johannesburg', 'province' => 'Gauteng'],
            ['name' => 'Pretoria', 'province' => 'Gauteng'],
            ['name' => 'Cape Town', 'province' => 'Western Cape'],
            ['name' => 'Durban', 'province' => 'KwaZulu-Natal'],
            ['name' => 'Port Elizabeth', 'province' => 'Eastern Cape'],
            ['name' => 'Bloemfontein', 'province' => 'Free State'],
            ['name' => 'East London', 'province' => 'Eastern Cape'],
            ['name' => 'Polokwane', 'province' => 'Limpopo'],
            ['name' => 'Nelspruit', 'province' => 'Mpumalanga'],
            ['name' => 'Kimberley', 'province' => 'Northern Cape'],
            ['name' => 'Rustenburg', 'province' => 'North West'],
            ['name' => 'Pietermaritzburg', 'province' => 'KwaZulu-Natal'],
            ['name' => 'Sandton', 'province' => 'Gauteng'],
            ['name' => 'Soweto', 'province' => 'Gauteng'],
            ['name' => 'Midrand', 'province' => 'Gauteng'],
            ['name' => 'Centurion', 'province' => 'Gauteng'],
            ['name' => 'Randburg', 'province' => 'Gauteng'],
            ['name' => 'Roodepoort', 'province' => 'Gauteng'],
            ['name' => 'Benoni', 'province' => 'Gauteng'],
            ['name' => 'Kempton Park', 'province' => 'Gauteng'],
        ];

        foreach ($cities as $i => $city) {
            City::create([
                'name' => $city['name'],
                'slug' => Str::slug($city['name']),
                'province' => $city['province'],
                'sort_order' => $i,
                'is_active' => true,
            ]);
        }
    }
}
