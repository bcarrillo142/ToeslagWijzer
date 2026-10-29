<?php

namespace App\Http\Controllers;

use App\Models\Calculation;
use App\Services\AllowanceCalculationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class CalculationController extends Controller
{
    public function create(Request $request): View
    {
        $slug = $request->string('toeslag')->toString();
        abort_unless($slug === '' || config("toeslagen.allowances.$slug"), 404);

        return view('proefberekening', ['selectedSlug' => $slug, 'selected' => $slug ? config("toeslagen.allowances.$slug") : null]);
    }

    public function store(Request $request, AllowanceCalculationService $calculator): RedirectResponse
    {
        $slug = $request->input('allowance_slug');
        abort_unless(config("toeslagen.allowances.$slug"), 404);
        $request->merge(['has_partner' => $request->boolean('has_partner'), 'lives_in_netherlands' => $request->boolean('lives_in_netherlands'), 'has_health_insurance' => $request->boolean('has_health_insurance'), 'independent_home' => $request->boolean('independent_home'), 'rental_agreement' => $request->boolean('rental_agreement'), 'has_child' => $request->boolean('has_child'), 'registered_childcare' => $request->boolean('registered_childcare'), 'applicant_activity' => $request->boolean('applicant_activity'), 'partner_activity' => $request->boolean('partner_activity'), 'child_benefit' => $request->boolean('child_benefit')]);
        $rules = ['allowance_slug' => ['required', 'string'], 'benefit_year' => ['required', 'integer', Rule::in([2026])], 'income' => ['required', 'numeric', 'min:0', 'max:99999999'], 'partner_income' => ['nullable', 'numeric', 'min:0', 'max:99999999'], 'assets' => ['nullable', 'numeric', 'min:0', 'max:999999999'], 'partner_assets' => ['nullable', 'numeric', 'min:0', 'max:999999999'], 'has_partner' => ['required', 'boolean'], 'lives_in_netherlands' => ['required', 'boolean']];
        if ($slug === 'zorgtoeslag') $rules += ['age' => ['required', 'integer', 'min:0', 'max:120'], 'has_health_insurance' => ['required', 'boolean']];
        if ($slug === 'huurtoeslag') $rules += ['age' => ['required', 'integer', 'min:0', 'max:120'], 'rent' => ['required', 'numeric', 'min:0', 'max:99999'], 'household_size' => ['required', 'integer', 'min:1', 'max:20'], 'independent_home' => ['required', 'boolean'], 'rental_agreement' => ['required', 'boolean'], 'has_child' => ['required', 'boolean']];
        if ($slug === 'kinderopvangtoeslag') $rules += ['children' => ['required', 'integer', 'min:1', 'max:20'], 'childcare_type' => ['required', Rule::in(['dagopvang', 'bso', 'gastouder'])], 'childcare_hours' => ['required', 'numeric', 'min:0', 'max:230'], 'childcare_hourly_rate' => ['required', 'numeric', 'min:0', 'max:999'], 'registered_childcare' => ['required', 'boolean'], 'applicant_activity' => ['required', 'boolean'], 'partner_activity' => ['required', 'boolean']];
        if ($slug === 'kindgebonden-budget') $rules += ['children' => ['required', 'integer', 'min:1', 'max:20'], 'children_12_15' => ['required', 'integer', 'min:0', 'max:20'], 'children_16_17' => ['required', 'integer', 'min:0', 'max:20'], 'child_benefit' => ['required', 'boolean']];
        $input = $request->validate($rules);
        $result = $calculator->calculate($slug, $input);
        $months = 12;
        $calculation = $request->user()->calculations()->create(['calculation_rule_set_id' => $result['rule_set']->id, 'allowance_slug' => $slug, 'benefit_year' => $input['benefit_year'], 'inputs' => $input, 'result_status' => $result['result_status'], 'eligibility_status' => $result['eligibility_status'], 'estimated_monthly_amount' => $result['monthly'], 'estimated_period_amount' => $result['monthly'] === null ? null : number_format(((float) $result['monthly']) * $months, 2, '.', ''), 'payment_frequency' => $result['payment_frequency'], 'explanation' => $result['explanation'], 'assumptions' => $result['assumptions'], 'calculated_at' => now()]);

        return redirect()->route('proefberekening.resultaat', $calculation);
    }

    public function result(Request $request, Calculation $calculation): View
    {
        abort_unless($calculation->user_id === $request->user()->id, 404);
        $calculation->load('ruleSet');
        return view('proefberekening-resultaat', compact('calculation'));
    }
}
