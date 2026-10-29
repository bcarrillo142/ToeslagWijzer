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

    public function create(): View
    {
        return view('nieuwe-aanvraag', ['allowances' => config('toeslagen.allowances')]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'allowance_slug' => ['required', 'string'],
            'contact_preference' => ['required', 'in:email'],
            'notes' => ['nullable', 'string', 'max:2000'],
        ]);
        abort_unless(config("toeslagen.allowances.{$validated['allowance_slug']}"), 404);

        $created = $request->user()->toeslagRequests()->create([
            'allowance_slug' => $validated['allowance_slug'],
            'benefit_year' => 2026,
            'status' => 'ingediend',
            'data' => ['contact_preference' => $validated['contact_preference'], 'notes' => $validated['notes'] ?? null],
            'submitted_at' => now(),
        ]);

        return redirect()->route('aanvragen.details', $created)->with('success', 'Uw interne aanvraag is opgeslagen.');
    }

    public function show(Request $request, int $id): View
    {
        $toeslagRequest = $request->user()->toeslagRequests()->findOrFail($id);
        $toeslagRequest->load('messages.sender', 'reviewer');

        return view('aanvraagdetails', compact('toeslagRequest'));
    }
}
