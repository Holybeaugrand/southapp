<?php

namespace Tests\Feature;

use App\Models\DonationSetting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminDonationSettingsTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_view_donation_settings_page(): void
    {
        $admin = User::factory()->create([
            'role' => 'admin',
            'is_active' => true,
        ]);

        $this->actingAs($admin)
            ->get(route('admin.donations.index'))
            ->assertOk()
            ->assertSee('Donations');
    }

    public function test_admin_can_save_donation_settings(): void
    {
        $admin = User::factory()->create([
            'role' => 'admin',
            'is_active' => true,
        ]);

        $this->actingAs($admin)
            ->put(route('admin.donations.update'), [
                'enabled' => '1',
                'button_label' => 'Support Us',
                'headline' => 'Help Improve SouthApp',
                'intro_text' => 'Every contribution helps the app grow.',
                'provider_name' => 'M-Pesa',
                'phone_number' => '+27 70 123 4567',
                'reference' => 'SOUTHAPP',
                'instructions' => "Open your wallet.\nSend support.\nConfirm after payment.",
                'thank_you_title' => 'Thank you',
                'thank_you_message' => 'Your support keeps SouthApp moving.',
                'privacy_note' => 'Never share your wallet PIN or OTP.',
            ])
            ->assertRedirect(route('admin.donations.index'));

        $this->assertSame('1', DonationSetting::get('enabled'));
        $this->assertSame('Support Us', DonationSetting::get('button_label'));
        $this->assertSame('M-Pesa', DonationSetting::get('provider_name'));
        $this->assertSame('+27 70 123 4567', DonationSetting::get('phone_number'));
        $this->assertTrue(DonationSetting::isAvailable());
    }

    public function test_admin_can_reset_donation_settings(): void
    {
        $admin = User::factory()->create([
            'role' => 'admin',
            'is_active' => true,
        ]);

        DonationSetting::setMany([
            'enabled' => '1',
            'button_label' => 'Support Us',
            'provider_name' => 'M-Pesa',
            'phone_number' => '+27 70 123 4567',
        ]);

        $this->actingAs($admin)
            ->post(route('admin.donations.reset'))
            ->assertRedirect(route('admin.donations.index'));

        $this->assertSame('0', DonationSetting::get('enabled'));
        $this->assertSame('Donate', DonationSetting::get('button_label'));
        $this->assertFalse(DonationSetting::isAvailable());
    }
}
