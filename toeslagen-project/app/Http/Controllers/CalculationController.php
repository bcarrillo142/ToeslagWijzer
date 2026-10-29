<?php

namespace App\Http\Controllers;

use App\Models\Calculation;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CalculationController extends Controller
{
    public function create(Request $request): View
    {
        $slug = $request->string('toeslag')->toString();
        abort_unless($slug === '' || config("toeslagen.allowances.$slug"), 404);

        return view('proefberekening', [
            'selectedSlug' => $slug,
            'selected' => $slug ? config("toeslagen.allowances.$slug") : null,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $slug = $request->input('allowance_slug');
        abort_unless(config("toeslagen.allowances.$slug"), 404);

        $rules = [
            'allowance_slug' => ['required', 'string'],
            'income' => ['required', 'integer', 'min:0', 'max:99999999'],
            'partner_income' => ['nullable', 'integer', 'min:0', 'max:99999999'],
        ];
        if ($slug === 'huurtoeslag') $rules['rent'] = ['required', 'numeric', 'min:0', 'max:99999'];
        if ($slug === 'kinderopvangtoeslag') $rules['childcare_hours'] = ['required', 'numeric', 'min:0', 'max:500'];
        if (in_array($slug, ['kinderopvangtoeslag', 'kindgebonden-budget'], true)) $rules['children'] = ['required', 'integer', 'min:0', 'max:20'];

        $validated = $request->validate($rules);
        $inputs = collect($validated)->except('allowance_slug')->all();
        $calculation = $request->user()->calculations()->create([
            'allowance_slug' => $slug,
            'benefit_year' => 2026,
            'inputs' => $inputs,
            'result_status' => 'indicatie_niet_berekend',
            'explanation' => 'Er is geen bedrag berekend omdat de officiële regels en actuele gegevens eerst gecontroleerd moeten worden.',
        ]);

        return redirect()->route('proefberekening.resultaat', $calculation);
    }

    public function result(Request $request, Calculation $calculation): View
    {
        abort_unless($calculation->user_id === $request->user()->id, 404);
        return view('proefberekening-resultaat', compact('calculation'));
    }
}
