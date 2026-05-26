<?php

namespace App\Console\Commands;

use App\Models\OtpSetting;
use Illuminate\Console\Command;

class ToggleOtpCommand extends Command
{
    protected $signature = 'otp:toggle {--enable} {--disable}';
    protected $description = 'Toggle OTP verification on/off for demo purposes';

    public function handle(): int
    {
        if ($this->option('enable')) {
            OtpSetting::updateOrCreate(['key' => 'enabled'], ['value' => 'true']);
            $this->info('🔒 OTP verification enabled');
            $this->line('Users will need to verify codes during login/registration');
            return 0;
        }

        if ($this->option('disable')) {
            OtpSetting::updateOrCreate(['key' => 'enabled'], ['value' => 'false']);
            $this->info('🔓 OTP verification disabled');
            $this->line('Users can login directly without verification codes');
            return 0;
        }

        // Toggle current state
        $current = OtpSetting::get('enabled', 'true') === 'true';
        $newState = $current ? 'false' : 'true';
        
        OtpSetting::updateOrCreate(['key' => 'enabled'], ['value' => $newState]);
        
        if ($newState === 'true') {
            $this->info('🔒 OTP verification enabled');
            $this->line('Users will need to verify codes during login/registration');
        } else {
            $this->info('🔓 OTP verification disabled');
            $this->line('Users can login directly without verification codes');
        }

        return 0;
    }
}
