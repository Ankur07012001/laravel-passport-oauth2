<?php

namespace Tests\Feature;

use App\Models\User;
use App\Providers\RouteServiceProvider;
use Illuminate\Auth\Events\Verified;
use Illuminate\Support\Facades\Notification;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\URL;

use Illuminate\Auth\Notifications\VerifyEmail;
use Tests\TestCase;

class EmailVerificationTest extends TestCase
{
    use RefreshDatabase;

    public function test_email_verification_screen_can_be_rendered()
    {
        $user = User::factory()->create([
            'email_verified_at' => null,
        ]);
        $response = $this->actingAs($user)->get('/verify-email');

        $response->assertStatus(200);
    }

    public function test_email_can_be_verified()
    {
        Event::fake();

        $user = User::factory()->create([
            'email_verified_at' => null,
        ]);

        $verificationUrl = URL::temporarySignedRoute(
            'verification.verify',
            now()->addMinutes(60),
            ['id' => $user->id, 'hash' => sha1($user->email)]
        );

        $response = $this->actingAs($user)->get($verificationUrl);

        Event::assertDispatched(Verified::class);
        $this->assertTrue($user->fresh()->hasVerifiedEmail());
        $response->assertRedirect(RouteServiceProvider::HOME . '?verified=1');
    }

    public function test_email_is_not_verified_with_invalid_hash()
    {
        $user = User::factory()->create([
            'email_verified_at' => null,
        ]);

        $verificationUrl = URL::temporarySignedRoute(
            'verification.verify',
            now()->addMinutes(60),
            ['id' => $user->id, 'hash' => sha1('wrong-email')]
        );

        $this->actingAs($user)->get($verificationUrl);

        $this->assertFalse($user->fresh()->hasVerifiedEmail());
    }


    // protected $verificationVerifyRouteName = 'verification.verify';

    // protected function successfulVerificationRoute()
    // {
    //     return route('/');
    // }

    // protected function verificationNoticeRoute()
    // {
    //     return route('verification.notice');
    // }

    // protected function validVerificationVerifyRoute($user)
    // {
    //     return URL::signedRoute($this->verificationVerifyRouteName, [
    //         'id' => $user->id,
    //         'hash' => sha1($user->getEmailForVerification()),
    //     ]);
    // }

    // protected function invalidVerificationVerifyRoute($user)
    // {
    //     return route($this->verificationVerifyRouteName, [
    //         'id' => $user->id,
    //         'hash' => 'invalid-hash',
    //     ]);
    // }

    // protected function verificationResendRoute()
    // {
    //     return route('verification.resend');
    // }

    // protected function loginRoute()
    // {
    //     return route('login');
    // }

    // public function test_GuestCannotSeeTheVerificationNotice()
    // {
    //     $response = $this->get($this->verificationNoticeRoute());

    //     $response->assertRedirect($this->loginRoute());
    // }


    // public function test_GuestCannotSeeTheVerificationVerifyRoute()
    // {
    //     $user = User::factory()->create([
    //         'id' => 1,
    //         'email_verified_at' => null,
    //     ]);

    //     $response = $this->get($this->validVerificationVerifyRoute($user));

    //     $response->assertRedirect($this->loginRoute());
    // }

    // public function test_UserCannotVerifyOthers()
    // {
    //     $user = User::factory()->create([
    //         'id' => 1,
    //         'email_verified_at' => null,
    //     ]);

    //     $user2 = User::factory()->create(['id' => 2, 'email_verified_at' => null]);

    //     $response = $this->actingAs($user)->get($this->validVerificationVerifyRoute($user2));

    //     $response->assertForbidden();
    //     $this->assertFalse($user2->fresh()->hasVerifiedEmail());
    // }


    // public function test_ForbiddenIsReturnedWhenSignatureIsInvalidInVerificationVerifyRoute()
    // {
    //     $user = User::factory()->create([
    //         'email_verified_at' => now(),
    //     ]);

    //     $response = $this->actingAs($user)->get($this->invalidVerificationVerifyRoute($user));

    //     $response->assertStatus(403);
    // }

    public function test_VerifyEmailValidatesUser()
    {

        $notification = new VerifyEmail();
        $user = User::factory()->create();


        $this->assertTrue($user->hasVerifiedEmail());

        $mail = $notification->toMail($user);
        $uri = $mail->actionUrl;


        $this->actingAs($user)
            ->get($uri);


        $this->assertTrue(User::find($user->id)->hasVerifiedEmail());
    }
}
