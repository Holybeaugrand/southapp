<?php

namespace Tests\Feature;

use App\Models\Business;
use App\Models\BusinessCategory;
use App\Models\City;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Tests\TestCase;

class AdminBusinessControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_load_the_business_edit_page(): void
    {
        $admin = User::factory()->create([
            'role' => 'admin',
        ]);

        $owner = User::factory()->create();

        $category = BusinessCategory::create([
            'name' => 'Food & Restaurant',
            'slug' => 'food-restaurant',
            'icon' => 'bi-egg-fried',
            'sort_order' => 1,
            'is_active' => true,
        ]);

        $city = City::create([
            'name' => 'Johannesburg',
            'slug' => 'johannesburg',
            'province' => 'Gauteng',
            'sort_order' => 1,
            'is_active' => true,
        ]);

        $business = Business::create([
            'user_id' => $owner->id,
            'business_category_id' => $category->id,
            'city_id' => $city->id,
            'name' => "Mama Esther's Kitchen",
            'slug' => Str::slug("Mama Esther's Kitchen") . '-abc12',
            'description' => 'Authentic home-style cooking.',
            'short_description' => 'Authentic Congolese cuisine made with love',
            'status' => 'active',
            'is_featured' => true,
            'is_verified' => true,
        ]);

        $response = $this->actingAs($admin)->get(route('admin.businesses.edit', $business));

        $response->assertOk();
        $response->assertSee('Edit Business');
        $response->assertViewHas('business', fn ($loadedBusiness) => $loadedBusiness->is($business));
        $response->assertViewHas('categories', fn ($categories) => $categories->contains('id', $category->id));
        $response->assertViewHas('cities', fn ($cities) => $cities->contains('id', $city->id));
    }
}
