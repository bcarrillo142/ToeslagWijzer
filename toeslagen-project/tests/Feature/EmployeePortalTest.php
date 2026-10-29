<?php

namespace Tests\Feature;

use App\Models\ToeslagRequest;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Http\Middleware\ValidateCsrfToken;
use Tests\TestCase;

class EmployeePortalTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutMiddleware(ValidateCsrfToken::class);
    }

    public function test_only_employees_can_open_the_employee_portal(): void
    {
        $citizen = User::factory()->create(['role' => User::ROLE_USER]);
        $employee = User::factory()->create(['role' => User::ROLE_MEDEWERKER]);

        $this->actingAs($citizen)->get(route('medewerker.dashboard'))->assertForbidden();
        $this->actingAs($employee)->get(route('medewerker.dashboard'))->assertOk();
    }

    public function test_employee_can_request_information_and_citizen_can_reply(): void
    {
        $citizen = User::factory()->create();
        $employee = User::factory()->create(['role' => User::ROLE_MEDEWERKER]);
        $request = $citizen->toeslagRequests()->create([
            'allowance_slug' => 'zorgtoeslag', 'benefit_year' => 2026, 'status' => ToeslagRequest::STATUS_INGEDIEND, 'data' => [], 'submitted_at' => now(),
        ]);

        $this->actingAs($employee)->post(route('medewerker.aanvragen.informatie.store', $request), ['body' => 'Stuur uw ontbrekende gegevens.'])->assertRedirect();
        $this->assertDatabaseHas('toeslag_requests', ['id' => $request->id, 'status' => ToeslagRequest::STATUS_AANVULLENDE_INFORMATIE, 'reviewed_by' => $employee->id]);
        $this->assertDatabaseHas('toeslag_request_messages', ['toeslag_request_id' => $request->id, 'sender_id' => $employee->id]);

        $this->actingAs($citizen)->post(route('aanvragen.berichten.store', $request), ['body' => 'Hierbij de gevraagde aanvulling.'])->assertRedirect();
        $this->assertDatabaseHas('toeslag_requests', ['id' => $request->id, 'status' => ToeslagRequest::STATUS_IN_BEHANDELING]);
        $this->assertDatabaseHas('toeslag_request_messages', ['toeslag_request_id' => $request->id, 'sender_id' => $citizen->id]);
    }

    public function test_employee_can_only_use_allowed_status_transitions(): void
    {
        $citizen = User::factory()->create();
        $employee = User::factory()->create(['role' => User::ROLE_MEDEWERKER]);
        $request = $citizen->toeslagRequests()->create([
            'allowance_slug' => 'huurtoeslag', 'benefit_year' => 2026, 'status' => ToeslagRequest::STATUS_INGEDIEND, 'data' => [], 'submitted_at' => now(),
        ]);

        $this->actingAs($employee)->put(route('medewerker.aanvragen.update', $request), ['status' => ToeslagRequest::STATUS_GOEDGEKEURD, 'review_note' => 'Te vroeg.'])->assertSessionHasErrors('status');
        $this->actingAs($employee)->put(route('medewerker.aanvragen.update', $request), ['status' => ToeslagRequest::STATUS_IN_BEHANDELING])->assertRedirect();
        $this->assertDatabaseHas('toeslag_requests', ['id' => $request->id, 'status' => ToeslagRequest::STATUS_IN_BEHANDELING]);
    }

    public function test_only_admin_can_assign_roles(): void
    {
        $citizen = User::factory()->create();
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);
        $target = User::factory()->create();

        $this->actingAs($citizen)->put(route('beheer.gebruikers.rol.update', $target), ['role' => User::ROLE_MEDEWERKER])->assertForbidden();
        $this->actingAs($admin)->put(route('beheer.gebruikers.rol.update', $target), ['role' => User::ROLE_MEDEWERKER])->assertRedirect();
        $this->assertDatabaseHas('users', ['id' => $target->id, 'role' => User::ROLE_MEDEWERKER]);
    }

    public function test_local_command_can_bootstrap_the_first_admin(): void
    {
        $user = User::factory()->create(['email' => 'eerste-admin@example.test']);

        $this->artisan('users:assign-role', ['email' => $user->email, 'role' => User::ROLE_ADMIN])->assertSuccessful();

        $this->assertDatabaseHas('users', ['id' => $user->id, 'role' => User::ROLE_ADMIN]);
    }
}
