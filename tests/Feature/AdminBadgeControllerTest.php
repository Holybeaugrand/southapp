<?php

namespace Tests\Feature;

use App\Models\BadgeType;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminBadgeControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_badges_index_loads_with_active_and_pending_user_counts(): void
    {
        $admin = User::factory()->create([
            'role' => 'admin',
        ]);

        $badge = BadgeType::create([
            'name' => 'Verified Seller',
            'slug' => 'verified-seller',
            'icon' => 'bi-patch-check-fill',
            'color' => '#1D9BF0',
            'bg_color' => '#E8F5FD',
            'description' => 'Verification for trusted sellers.',
            'label' => 'Verified',
            'priority' => 10,
            'is_active' => true,
            'is_public' => true,
            'requires_approval' => true,
            'show_on_listings' => true,
            'show_on_profile' => true,
            'show_on_card' => true,
        ]);

        $activeUser = User::factory()->create();
        $pendingUser = User::factory()->create();

        $badge->users()->attach($activeUser->id, [
            'status' => 'active',
            'granted_by' => $admin->id,
            'granted_at' => now(),
        ]);

        $badge->users()->attach($pendingUser->id, [
            'status' => 'pending',
            'granted_by' => $admin->id,
            'granted_at' => now(),
        ]);

        $response = $this->actingAs($admin)->get(route('admin.badges.index'));

        $response->assertOk();
        $response->assertViewHas('badgeTypes', function ($badgeTypes) use ($badge) {
            $loadedBadge = $badgeTypes->firstWhere('id', $badge->id);

            return $loadedBadge
                && (int) $loadedBadge->total_users === 1
                && (int) $loadedBadge->pending_users === 1;
        });
    }
}
