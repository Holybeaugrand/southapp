<?php

namespace Tests\Feature;

use App\Mail\OtpCodeMail;
use App\Models\OtpSetting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Client\Request as HttpRequest;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class OtpSystemTest extends TestCase
{
    use RefreshDatabase;

    public function test_registration_uses_otp_and_verifies_the_account(): void
    {
        Mail::fake();

        $response = $this->post('/register', [
            'name' => 'Test User',
            'email' => 'test@example.com',
            'phone' => '0812345678',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);

        $response->assertRedirect(route('otp.show'));

        $code = null;
        Mail::assertSent(OtpCodeMail::class, function (OtpCodeMail $mail) use (&$code) {
            $code = $mail->code;

            return true;
        });

        $this->post(route('otp.resend'))->assertSessionHasErrors('code');

        $verify = $this->post(route('otp.verify'), [
            'code' => $code,
        ]);

        $verify->assertRedirect(route('otp.show'));

        $user = User::where('email', 'test@example.com')->firstOrFail();

        $this->assertAuthenticatedAs($user);
        $this->assertNotNull($user->fresh()->email_verified_at);
    }

    public function test_login_requires_otp_before_authenticating(): void
    {
        Mail::fake();

        $user = User::factory()->create([
            'email' => 'login@example.com',
            'password' => Hash::make('password123'),
            'email_verified_at' => now(),
        ]);

        $response = $this->post('/login', [
            'email' => $user->email,
            'password' => 'password123',
            'remember' => true,
        ]);

        $response->assertRedirect(route('otp.show'));
        $this->assertGuest();

        $code = null;
        Mail::assertSent(OtpCodeMail::class, function (OtpCodeMail $mail) use (&$code) {
            $code = $mail->code;

            return true;
        });

        $verify = $this->post(route('otp.verify'), [
            'code' => $code,
        ]);

        $verify->assertRedirect(route('otp.show'));
        $this->assertAuthenticatedAs($user);
    }

    public function test_password_reset_uses_otp_before_allowing_a_new_password(): void
    {
        Mail::fake();

        $user = User::factory()->create([
            'email' => 'reset@example.com',
            'password' => Hash::make('password123'),
            'email_verified_at' => now(),
        ]);

        $response = $this->post(route('password.email'), [
            'email' => $user->email,
        ]);

        $response->assertRedirect(route('otp.show'));

        $code = null;
        Mail::assertSent(OtpCodeMail::class, function (OtpCodeMail $mail) use (&$code) {
            $code = $mail->code;

            return true;
        });

        $this->post(route('otp.verify'), [
            'code' => $code,
        ])->assertRedirect(route('otp.show'));

        $this->get(route('password.reset'))
            ->assertOk()
            ->assertSee('Choose a new password');

        $this->post(route('password.update'), [
            'password' => 'new-password123',
            'password_confirmation' => 'new-password123',
        ])->assertRedirect(route('login'));

        $this->assertTrue(Hash::check('new-password123', $user->fresh()->password));
    }

    public function test_phone_verification_uses_the_sms_delivery_path(): void
    {
        Http::fake(function (HttpRequest $request) {
            return Http::response([], 200);
        });

        OtpSetting::setMany([
            'sms_driver' => 'http',
            'sms_endpoint' => 'https://sms.test/send',
        ]);

        $user = User::factory()->create([
            'email' => 'phone@example.com',
            'password' => Hash::make('password123'),
            'phone' => '0812345678',
            'phone_verified_at' => null,
            'email_verified_at' => now(),
        ]);

        $this->actingAs($user)
            ->post(route('account.verification.phone'))
            ->assertRedirect(route('otp.show'));

        $payload = null;
        Http::assertSent(function (HttpRequest $request) use (&$payload) {
            $payload = $request->data();

            return true;
        });

        $code = $payload['code'] ?? null;

        $this->assertNotNull($code);

        $this->post(route('otp.verify'), [
            'code' => $code,
        ])->assertRedirect(route('otp.show'));

        $this->assertNotNull($user->fresh()->phone_verified_at);
    }

    public function test_admin_can_update_otp_settings(): void
    {
        $admin = User::factory()->create([
            'role' => 'admin',
            'email' => 'admin@example.com',
            'email_verified_at' => now(),
            'phone_verified_at' => now(),
        ]);

        $this->actingAs($admin)
            ->put(route('admin.otp.update'), [
                'enabled' => '1',
                'code_length' => 6,
                'expires_minutes' => 12,
                'resend_cooldown_seconds' => 45,
                'max_attempts' => 5,
                'max_resends' => 3,
                'lockout_minutes' => 20,
                'registration_channel' => 'email',
                'login_channel' => 'email',
                'password_reset_channel' => 'email',
                'email_verification_channel' => 'email',
                'phone_verification_channel' => 'sms',
                'sensitive_action_channel' => 'email',
                'sms_driver' => 'log',
                'sms_endpoint' => '',
                'sms_method' => 'POST',
                'sms_api_key' => '',
                'sms_sender' => 'SouthApp',
                'sms_body_template' => '{app} code: {code}. Expires in {minutes} minutes.',
                'email_sender_name' => 'SouthApp',
                'email_subject_prefix' => 'Verification code',
            ])
            ->assertRedirect(route('admin.otp.index'));

        $this->assertSame('12', OtpSetting::get('expires_minutes'));
        $this->assertSame('45', OtpSetting::get('resend_cooldown_seconds'));
    }
}
