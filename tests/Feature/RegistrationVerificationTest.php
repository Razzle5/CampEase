<?php

namespace Tests\Feature;

use App\Mail\RegisterVerificationOtpMail;
use App\Mail\RegistrationWelcomeMail;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class RegistrationVerificationTest extends TestCase
{
    use RefreshDatabase;

    public function test_registration_sends_verification_otp_and_requires_verification_before_creating_user(): void
    {
        Mail::fake();

        $response = $this->post('/register', [
            'name' => 'Budi Hartono',
            'email' => 'budi@example.com',
            'phone' => '081234567890',
            'password' => 'Secret123!',
            'password_confirmation' => 'Secret123!',
            'terms' => '1',
        ]);

        $response->assertRedirect(route('register.verify-form'));
        $this->assertGuest();
        $this->assertDatabaseMissing('users', ['email' => 'budi@example.com']);

        $sentOtp = null;
        Mail::assertSent(RegisterVerificationOtpMail::class, function (RegisterVerificationOtpMail $mail) use (&$sentOtp) {
            $sentOtp = $mail->otp;

            return $mail->hasTo('budi@example.com') && $mail->recipientName === 'Budi Hartono';
        });

        $this->assertNotNull($sentOtp);
        $this->assertMatchesRegularExpression('/^\d{6}$/', $sentOtp);

        // Wrong OTP should fail and keep user unauthenticated
        $wrongRes = $this->post('/register/verify', ['otp' => $sentOtp === '000000' ? '111111' : '000000']);
        $wrongRes->assertSessionHas('error');
        $this->assertGuest();
        $this->assertDatabaseMissing('users', ['email' => 'budi@example.com']);
        Mail::assertNotSent(RegistrationWelcomeMail::class);

        // Valid OTP activates user with email_verified_at
        $verifyRes = $this->post('/register/verify', ['otp' => $sentOtp]);
        $verifyRes->assertRedirect(route('guest.home'));
        $this->assertAuthenticated();

        $user = User::where('email', 'budi@example.com')->first();
        $this->assertNotNull($user);
        $this->assertNotNull($user->email_verified_at);
        $this->assertEquals('user', $user->role);
        $this->assertEquals('active', $user->status);

        Mail::assertSent(RegistrationWelcomeMail::class, function (RegistrationWelcomeMail $mail) use ($user) {
            return $mail->hasTo('budi@example.com') && $mail->user->is($user);
        });
    }

    public function test_resend_otp_enforces_cooldown_and_max_attempts_resets_session(): void
    {
        Mail::fake();

        $this->post('/register', [
            'name' => 'Siti Aminah',
            'email' => 'siti@example.com',
            'phone' => '081299998888',
            'password' => 'Secret123!',
            'password_confirmation' => 'Secret123!',
            'terms' => '1',
        ])->assertRedirect(route('register.verify-form'));

        // Immediate resend blocked by 60s cooldown
        $this->post('/register/resend-otp')->assertSessionHas('error');

        // Travel forward 61s and resend succeeds
        $this->travel(61)->seconds();
        $this->post('/register/resend-otp')->assertSessionHas('success');
        Mail::assertSent(RegisterVerificationOtpMail::class, 2);

        // 5 wrong attempts invalidate session and redirect to /register
        for ($i = 0; $i < 5; $i++) {
            $this->post('/register/verify', ['otp' => '999999']);
        }

        $locked = $this->post('/register/verify', ['otp' => '999999']);
        $locked->assertRedirect(route('register'));
        $this->assertDatabaseMissing('users', ['email' => 'siti@example.com']);
    }

    public function test_resend_api_mailer_sends_otp_over_https_api(): void
    {
        Http::fake([
            'https://api.resend.com/emails' => Http::response(['id' => 'email_123'], 200),
        ]);

        config([
            'mail.default' => 'resend_api',
            'services.resend.key' => 're_test_key',
            'mail.from.address' => 'noreply@campease.my.id',
            'mail.from.name' => 'CampEase',
        ]);

        Mail::to('penyewa@example.com')->send(new RegisterVerificationOtpMail('Penyewa', '654321'));

        Http::assertSent(function ($request) {
            return $request->url() === 'https://api.resend.com/emails'
                && $request->hasHeader('Authorization', 'Bearer re_test_key')
                && $request['from'] === 'CampEase <noreply@campease.my.id>'
                && $request['to'] === ['penyewa@example.com']
                && str_contains((string) $request['html'], '654321');
        });
    }

    public function test_home_page_does_not_render_order_form_before_or_after_login(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertDontSee('Form Pemesanan CampEase')
            ->assertDontSee('id="rental-order-form"', false);

        $user = User::create([
            'name' => 'Penyewa Aktif',
            'email' => 'penyewa@example.com',
            'phone' => '081234567890',
            'role' => 'user',
            'status' => 'active',
            'email_verified_at' => now(),
            'password' => bcrypt('Secret123!'),
        ]);

        $this->actingAs($user)
            ->get('/')
            ->assertOk()
            ->assertDontSee('Form Pemesanan CampEase')
            ->assertDontSee('id="rental-order-form"', false);
    }
}
