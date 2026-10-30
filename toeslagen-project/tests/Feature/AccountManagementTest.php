<?php

namespace Tests\Feature;

use App\Models\ToeslagRequest;
use App\Models\User;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Http\Middleware\ValidateCsrfToken;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Password;
use Tests\TestCase;

class AccountManagementTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutMiddleware(ValidateCsrfToken::class);
    }

    public function test_citizen_can_cancel_or_delete_only_own_unreviewed_request(): void
    {
        $citizen = User::factory()->create();
        $cancelled = $citizen->toeslagRequests()->create(['allowance_slug' => 'zorgtoeslag', 'benefit_year' => 2026, 'status' => ToeslagRequest::STATUS_INGEDIEND, 'data' => [], 'submitted_at' => now()]);
        $deleted = $citizen->toeslagRequests()->create(['allowance_slug' => 'huurtoeslag', 'benefit_year' => 2026, 'status' => ToeslagRequest::STATUS_INGEDIEND, 'data' => [], 'submitted_at' => now()]);

        $this->actingAs($citizen)->put(route('aanvragen.annuleren', $cancelled))->assertRedirect();
        $this->assertDatabaseHas('toeslag_requests', ['id' => $cancelled->id, 'status' => ToeslagRequest::STATUS_GEANNULEERD]);

        $this->actingAs($citizen)->delete(route('aanvragen.destroy', $deleted))->assertRedirect(route('aanvragen.index'));
        $this->assertDatabaseMissing('toeslag_requests', ['id' => $deleted->id]);
    }

    public function test_admin_can_block_and_delete_another_user_but_not_self(): void
    {
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);
        $target = User::factory()->create();

        $this->actingAs($admin)->put(route('beheer.gebruikers.blokkeren', $target))->assertRedirect();
        $this->assertDatabaseHas('users', ['id' => $target->id, 'is_blocked' => true]);
        $this->app['auth']->logout();
        $this->post(route('login.store'), ['email' => $target->email, 'password' => 'password'])->assertSessionHasErrors('email');

        $this->actingAs($admin)->delete(route('beheer.gebruikers.destroy', $target))->assertRedirect();
        $this->assertDatabaseMissing('users', ['id' => $target->id]);
        $this->actingAs($admin)->delete(route('beheer.gebruikers.destroy', $admin))->assertStatus(422);
    }

    public function test_user_can_reset_password_with_valid_token(): void
    {
        Notification::fake();
        $user = User::factory()->create(['password' => 'oude-wachtwoord']);

        $this->post(route('password.email'), ['email' => $user->email])->assertSessionHas('success');
        Notification::assertSentTo($user, ResetPassword::class);

        $token = Password::broker()->createToken($user);
        $this->post(route('password.update'), ['token' => $token, 'email' => $user->email, 'password' => 'nieuw-wachtwoord', 'password_confirmation' => 'nieuw-wachtwoord'])->assertRedirect(route('login'));
        $this->assertTrue(Hash::check('nieuw-wachtwoord', $user->fresh()->password));
    }
}
