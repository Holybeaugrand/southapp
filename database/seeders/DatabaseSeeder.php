<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\SellerProfile;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            CategorySeeder::class,
            CitySeeder::class,
        ]);

        // Admin user
        $admin = User::create([
            'name' => 'Admin',
            'email' => 'admin@southapp.co.za',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'is_active' => true,
            'email_verified_at' => now(),
        ]);

        // Demo user
        $user = User::create([
            'name' => 'Demo User',
            'email' => 'user@southapp.co.za',
            'password' => Hash::make('password'),
            'phone' => '0812345678',
            'role' => 'user',
            'is_active' => true,
            'email_verified_at' => now(),
            'phone_verified_at' => now(),
        ]);

        SellerProfile::create([
            'user_id' => $user->id,
            'business_name' => 'Demo Shop',
            'bio' => 'Welcome to my shop!',
            'whatsapp' => '0812345678',
            'phone' => '0812345678',
            'city_id' => 1,
        ]);

        $this->call(DemoListingSeeder::class);
    }
}
