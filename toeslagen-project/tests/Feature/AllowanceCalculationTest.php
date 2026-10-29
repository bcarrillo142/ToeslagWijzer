<?php

namespace Tests\Feature;

use App\Models\Calculation;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Http\Middleware\ValidateCsrfToken;
use Tests\TestCase;

class AllowanceCalculationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutMiddleware(ValidateCsrfToken::class);
    }

    public function test_2026_zorgtoeslag_calculation_is_saved_with_a_monthly_amount(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user)->post(route('proefberekening.store'), $this->common('zorgtoeslag') + ['age' => 25, 'has_health_insurance' => 1])->assertRedirect();
        $this->assertDatabaseHas('calculations', ['user_id' => $user->id, 'allowance_slug' => 'zorgtoeslag', 'eligibility_status' => 'waarschijnlijk_recht', 'estimated_monthly_amount' => 129]);
    }

    public function test_2026_huurtoeslag_calculation_uses_monthly_payment_frequency(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user)->post(route('proefberekening.store'), $this->common('huurtoeslag') + ['age' => 30, 'rent' => 703, 'household_size' => 1, 'independent_home' => 1, 'rental_agreement' => 1, 'has_child' => 0])->assertRedirect();
        $calculation = Calculation::latest('id')->firstOrFail();
        $this->assertSame('monthly', $calculation->payment_frequency);
        $this->assertGreaterThan(0, (float) $calculation->estimated_monthly_amount);
    }

    public function test_2026_kinderopvangtoeslag_calculates_standard_single_child_case(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user)->post(route('proefberekening.store'), $this->common('kinderopvangtoeslag') + ['children' => 1, 'childcare_type' => 'dagopvang', 'childcare_hours' => 100, 'childcare_hourly_rate' => 10, 'registered_childcare' => 1, 'applicant_activity' => 1, 'partner_activity' => 0])->assertRedirect();
        $this->assertDatabaseHas('calculations', ['user_id' => $user->id, 'allowance_slug' => 'kinderopvangtoeslag', 'estimated_monthly_amount' => 960]);
    }

    public function test_2026_kindgebonden_budget_calculates_standard_case(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user)->post(route('proefberekening.store'), $this->common('kindgebonden-budget') + ['children' => 1, 'children_12_15' => 0, 'children_16_17' => 0, 'child_benefit' => 1])->assertRedirect();
        $this->assertDatabaseHas('calculations', ['user_id' => $user->id, 'allowance_slug' => 'kindgebonden-budget', 'estimated_monthly_amount' => 499]);
    }

    private function common(string $slug): array
    {
        return ['allowance_slug' => $slug, 'benefit_year' => 2026, 'income' => 19000, 'partner_income' => 0, 'assets' => 0, 'partner_assets' => 0, 'has_partner' => 0, 'lives_in_netherlands' => 1];
    }
}
