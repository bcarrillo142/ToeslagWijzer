<?php

namespace Tests\Feature;

use App\Models\ToeslagRequest;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Http\Middleware\ValidateCsrfToken;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AuthenticationAndWorkflowTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutMiddleware(ValidateCsrfToken::class);
    }

    public function test_user_can_register_with_a_hashed_password(): void
    {
        $response = $this->post(route('registreren.store'), [
            'name' => 'Test Gebruiker',
            'email' => 'test@example.test',
            'password' => 'veilig-wachtwoord',
            'password_confirmation' => 'veilig-wachtwoord',
        ]);

        $response->assertRedirect(route('dashboard'));
        $user = User::where('email', 'test@example.test')->firstOrFail();
        $this->assertAuthenticatedAs($user);
        $this->assertTrue(Hash::check('veilig-wachtwoord', $user->password));
        $this->assertNotSame('veilig-wachtwoord', $user->password);
    }

    public function test_private_pages_require_authentication(): void
    {
        $this->get(route('dashboard'))->assertRedirect(route('login'));
        $this->get(route('mijn-gegevens'))->assertRedirect(route('login'));
        $this->get(route('aanvragen.index'))->assertRedirect(route('login'));
    }

    public function test_user_can_update_profile_and_partner_data(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user)->put(route('mijn-gegevens.update'), [
            'name' => 'Nieuwe Naam', 'email' => $user->email, 'address' => 'Teststraat 1',
            'city' => 'Amsterdam', 'annual_income' => 24000, 'household_size' => 2,
        ])->assertRedirect();
        $this->assertDatabaseHas('users', ['id' => $user->id, 'city' => 'Amsterdam', 'household_size' => 2]);

        $this->actingAs($user)->put(route('partnergegevens.update'), [
            'name' => 'Partner Test', 'email' => 'partner@example.test', 'annual_income' => 18000,
        ])->assertRedirect();
        $this->assertDatabaseHas('partners', ['user_id' => $user->id, 'name' => 'Partner Test']);
    }

    public function test_user_can_save_a_calculation_and_internal_request(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user)->post(route('proefberekening.store'), [
            'allowance_slug' => 'huurtoeslag', 'benefit_year' => 2026, 'income' => 24000, 'partner_income' => 0,
            'assets' => 0, 'partner_assets' => 0, 'has_partner' => 0, 'lives_in_netherlands' => 1,
            'age' => 30, 'rent' => 650, 'household_size' => 1, 'independent_home' => 1, 'rental_agreement' => 1, 'has_child' => 0,
        ])->assertRedirect();
        $this->assertDatabaseHas('calculations', ['user_id' => $user->id, 'allowance_slug' => 'huurtoeslag']);

        $calculation = $user->calculations()->latest()->firstOrFail();
        $this->actingAs($user)->post(route('aanvragen.store'), [
            'calculation_id' => $calculation->id, 'allowance_slug' => 'huurtoeslag', 'contact_preference' => 'email', 'notes' => 'Testaanvraag',
        ])->assertRedirect();
        $this->assertDatabaseHas('toeslag_requests', ['user_id' => $user->id, 'allowance_slug' => 'huurtoeslag', 'calculation_id' => $calculation->id]);
    }

    public function test_user_cannot_view_another_users_request(): void
    {
        $owner = User::factory()->create();
        $otherUser = User::factory()->create();
        $request = $owner->toeslagRequests()->create([
            'allowance_slug' => 'zorgtoeslag', 'benefit_year' => 2026,
            'status' => 'ingediend', 'data' => [], 'submitted_at' => now(),
        ]);

        $this->actingAs($otherUser)->get(route('aanvragen.details', $request))->assertNotFound();
    }
}
