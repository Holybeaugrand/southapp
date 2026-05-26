<?php

namespace Database\Seeders;

use App\Models\OtpChallenge;
use App\Models\OtpSetting;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DemoOtpSeeder extends Seeder
{
    public function run(): void
    {
        // First, disable OTP for demo purposes
        OtpSetting::updateOrCreate(
            ['key' => 'enabled'],
            ['value' => 'false']
        );
        
        $this->command->info('🔓 OTP verification disabled for demo');
        $this->command->info('You can now login without verification codes:');
        $this->command->info('Admin: admin@southapp.co.za / password');
        $this->command->info('User: user@southapp.co.za / password');
        $this->command->line('');
        
        // Clean up any existing challenges
        OtpChallenge::where('expires_at', '<', now())->delete();
        
        // If you want to re-enable OTP later, uncomment this:
        $this->command->info('To re-enable OTP verification, run:');
        $this->command->info('php artisan tinker --execute="\\App\\Models\\OtpSetting::updateOrCreate([\'key\' => \'enabled\'], [\'value\' => \'true\']);"');
        
        // Create demo challenges with known codes for testing
        $admin = User::where('email', 'admin@southapp.co.za')->first();
        $user = User::where('email', 'user@southapp.co.za')->first();

        $demoCodes = [
            'admin' => '111111',
            'user' => '222222',
        ];

        if ($admin) {
            OtpChallenge::where('user_id', $admin->id)->delete();
            $challenge = OtpChallenge::create([
                'user_id' => $admin->id,
                'purpose' => 'login',
                'channel' => 'email',
                'destination' => encrypt($admin->email),
                'code_hash' => Hash::make($demoCodes['admin']),
                'code_length' => 6,
                'attempts' => 0,
                'max_attempts' => 5,
                'resend_count' => 0,
                'max_resends' => 5,
                'expires_at' => now()->addHours(24),
                'resend_available_at' => now(),
                'delivery_status' => 'delivered',
                'ip_address' => '127.0.0.1',
                'user_agent' => 'Demo Seeder',
            ]);
            
            // Store in session for demo
            session(['demo_otp_admin' => $demoCodes['admin']]);
            $this->command->info("📱 Demo Admin OTP: {$demoCodes['admin']} (valid 24h)");
        }

        if ($user) {
            OtpChallenge::where('user_id', $user->id)->delete();
            $challenge = OtpChallenge::create([
                'user_id' => $user->id,
                'purpose' => 'login',
                'channel' => 'email',
                'destination' => encrypt($user->email),
                'code_hash' => Hash::make($demoCodes['user']),
                'code_length' => 6,
                'attempts' => 0,
                'max_attempts' => 5,
                'resend_count' => 0,
                'max_resends' => 5,
                'expires_at' => now()->addHours(24),
                'resend_available_at' => now(),
                'delivery_status' => 'delivered',
                'ip_address' => '127.0.0.1',
                'user_agent' => 'Demo Seeder',
            ]);
            
            // Store in session for demo
            session(['demo_otp_user' => $demoCodes['user']]);
            $this->command->info("📱 Demo User OTP: {$demoCodes['user']} (valid 24h)");
        }
    }
}
