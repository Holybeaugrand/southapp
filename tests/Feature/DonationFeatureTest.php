<?php

namespace Tests\Feature;

use App\Models\DonationSetting;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DonationFeatureTest extends TestCase
{
    use RefreshDatabase;

    public function test_donate_button_is_visible_in_app_shell_when_feature_is_available(): void
    {
        DonationSetting::setMany([
            'enabled' => '1',
            'button_label' => 'Support Us',
            'provider_name' => 'M-Pesa',
            'phone_number' => '+27 70 123 4567',
        ]);

        $this->get(route('about'))
            ->assertOk()
            ->assertSee('Support Us');
    }

    public function test_donation_page_is_accessible_when_feature_is_available(): void
    {
        DonationSetting::setMany([
            'enabled' => '1',
            'button_label' => 'Donate',
            'headline' => 'Support SouthApp',
            'provider_name' => 'E-wallet',
            'phone_number' => '+27 70 123 4567',
            'reference' => 'SOUTHAPP',
        ]);

        $this->get(route('donations.show'))
            ->assertOk()
            ->assertSee('Support SouthApp')
            ->assertSee('E-wallet')
            ->assertSee('+27 70 123 4567')
            ->assertSee('SOUTHAPP');
    }

    public function test_donation_page_redirects_when_feature_is_disabled(): void
    {
        $this->get(route('donations.show'))
            ->assertRedirect(route('home'))
            ->assertSessionHas('error', 'Donations are currently unavailable.');
    }

    public function test_user_can_confirm_a_donation_attempt(): void
    {
        DonationSetting::setMany([
            'enabled' => '1',
            'provider_name' => 'E-wallet',
            'phone_number' => '+27 70 123 4567',
            'thank_you_message' => 'Thanks for backing SouthApp.',
        ]);

        $this->post(route('donations.confirm'))
            ->assertRedirect(route('donations.show'))
            ->assertSessionHas('success', 'Thanks for backing SouthApp.');
    }
}
