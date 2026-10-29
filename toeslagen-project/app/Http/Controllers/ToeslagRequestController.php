<?php

namespace App\Http\Controllers;

use App\Models\ToeslagRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ToeslagRequestController extends Controller
{
    public function index(Request $request): View
    {
        return view('mijn-aanvragen', ['requests' => $request->user()->toeslagRequests()->latest()->get()]);
    }

    public function create(Request $request): View
    {
        $calculation = null;
        if ($request->filled('calculation_id')) $calculation = $request->user()->calculations()->findOrFail($request->integer('calculation_id'));
        return view('nieuwe-aanvraag', ['allowances' => config('toeslagen.allowances'), 'calculation' => $calculation]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'allowance_slug' => ['required', 'string'], 'calculation_id' => ['required', 'integer'],
            'contact_preference' => ['required', 'in:email'],
            'notes' => ['nullable', 'string', 'max:2000'],
        ]);
        abort_unless(config("toeslagen.allowances.{$validated['allowance_slug']}"), 404);

        $calculation = $request->user()->calculations()->findOrFail($validated['calculation_id']);
        if ($calculation->allowance_slug !== $validated['allowance_slug']) return back()->withErrors(['calculation_id' => 'De gekozen berekening hoort niet bij deze toeslag.']);
        if ($calculation->eligibility_status !== 'waarschijnlijk_recht') return back()->withErrors(['calculation_id' => 'Alleen een volledige berekening met waarschijnlijk recht kan worden ingediend.']);
        $created = $request->user()->toeslagRequests()->create([
            'calculation_id' => $calculation->id,
            'allowance_slug' => $validated['allowance_slug'],
            'benefit_year' => $calculation->benefit_year, 'calculation_year' => $calculation->benefit_year,
            'status' => 'ingediend',
            'eligibility_status' => $calculation->eligibility_status, 'estimated_monthly_amount' => $calculation->estimated_monthly_amount, 'estimated_period_amount' => $calculation->estimated_period_amount, 'payment_frequency' => $calculation->payment_frequency,
            'data' => ['contact_preference' => $validated['contact_preference'], 'notes' => $validated['notes'] ?? null],
            'submitted_at' => now(),
        ]);
        $created->statusHistory()->create(['changed_by' => $request->user()->id, 'to_status' => ToeslagRequest::STATUS_INGEDIEND, 'note' => 'Interne aanvraag ingediend.']);

        return redirect()->route('aanvragen.details', $created)->with('success', 'Uw interne aanvraag is opgeslagen.');
    }

    public function show(Request $request, int $id): View
    {
        $toeslagRequest = $request->user()->toeslagRequests()->findOrFail($id);
        $toeslagRequest->load('messages.sender', 'reviewer');

        return view('aanvraagdetails', compact('toeslagRequest'));
    }
}
