<?php

namespace Tests\Feature;

use App\Models\AdPlacement;
use App\Models\AdSetting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminAdsManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_save_google_admob_settings(): void
    {
        $admin = User::factory()->create([
            'role' => 'admin',
        ]);

        $this->actingAs($admin)
            ->put(route('admin.ads.settings'), [
                'adsense_client_id' => 'ca-pub-1234567890123456',
                'ads_enabled' => '1',
                'ads_txt' => 'google.com, pub-1234567890123456, DIRECT, f08c47fec0942fa0',
                'admob_app_id' => 'ca-app-pub-1234567890123456~1234567890',
                'admob_enabled' => '1',
            ])
            ->assertRedirect();

        $this->assertSame('ca-app-pub-1234567890123456~1234567890', AdSetting::get('admob_app_id'));
        $this->assertSame('1', AdSetting::get('admob_enabled'));
        $this->assertNull(AdSetting::query()->where('key', 'mobi_site_id')->value('value'));
        $this->assertNull(AdSetting::query()->where('key', 'mobi_enabled')->value('value'));
    }

    public function test_admin_can_create_an_admob_placement(): void
    {
        $admin = User::factory()->create([
            'role' => 'admin',
        ]);

        $this->actingAs($admin)
            ->post(route('admin.ads.store'), [
                'name' => 'Mobile feed ad',
                'provider' => 'admob',
                'slot_id' => 'ca-app-pub-1234567890123456/1234567890',
                'custom_code' => '',
                'format' => 'rectangle',
                'position' => 'home_after_latest',
            ])
            ->assertRedirect();

        $placement = AdPlacement::query()->firstOrFail();

        $this->assertSame('admob', $placement->provider);
        $this->assertSame('ca-app-pub-1234567890123456/1234567890', $placement->slot_id);
    }

    public function test_legacy_mobi_provider_is_normalized_to_admob(): void
    {
        $placement = AdPlacement::query()->create([
            'name' => 'Legacy mobile ad',
            'provider' => 'mobi',
            'slot_id' => 'legacy-zone-id',
            'custom_code' => null,
            'format' => 'auto',
            'position' => 'home_after_hero',
            'is_active' => true,
            'sort_order' => 0,
        ]);

        $this->assertSame('admob', $placement->fresh()->provider);
    }
}
