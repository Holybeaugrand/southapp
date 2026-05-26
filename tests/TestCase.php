<?php

namespace Tests;

use App\Models\DonationSetting;
use Illuminate\Foundation\Testing\TestCase as BaseTestCase;
use App\Models\OtpSetting;
use App\Models\SmtpSetting;
use Illuminate\Support\Facades\Mail;

abstract class TestCase extends BaseTestCase
{
    use CreatesApplication;

    protected function tearDown(): void
    {
        DonationSetting::resetRuntimeState();
        OtpSetting::resetRuntimeState();
        SmtpSetting::resetRuntimeState();
        Mail::forgetMailers();

        parent::tearDown();
    }
}
