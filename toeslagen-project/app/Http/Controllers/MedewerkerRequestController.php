<?php

namespace App\Http\Controllers;

use App\Models\ToeslagRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Validation\Rule;

class MedewerkerRequestController extends Controller
{
    public function dashboard(): View
    {
        $counts = collect(ToeslagRequest::statuses())->mapWithKeys(fn (string $label, string $status) => [$status => ToeslagRequest::where('status', $status)->count()]);

        return view('medewerker.dashboard', compact('counts'));
    }

    public function index(Request $request): View
    {
        $status = $request->string('status')->toString();
        abort_unless($status === '' || array_key_exists($status, ToeslagRequest::statuses()), 404);
        $requests = ToeslagRequest::query()->with('user')->when($status !== '', fn ($query) => $query->where('status', $status))->latest()->paginate(15)->withQueryString();

        return view('medewerker.aanvragen.index', ['requests' => $requests, 'selectedStatus' => $status, 'statuses' => ToeslagRequest::statuses()]);
    }

    public function show(ToeslagRequest $toeslagRequest): View
    {
        $this->authorize('view', $toeslagRequest);
        $toeslagRequest->load('user:id,name,email', 'reviewer:id,name', 'messages.sender:id,name,role');

        return view('medewerker.aanvragen.show', ['toeslagRequest' => $toeslagRequest, 'statuses' => ToeslagRequest::statuses()]);
    }

    public function update(Request $request, ToeslagRequest $toeslagRequest): RedirectResponse
    {
        $this->authorize('review', $toeslagRequest);
        $validated = $request->validate([
            'status' => ['required', Rule::in(array_keys(ToeslagRequest::statuses()))],
            'review_note' => ['nullable', 'string', 'max:4000'],
        ]);

        if (! $toeslagRequest->canTransitionTo($validated['status'])) {
            return back()->withErrors(['status' => 'Deze statuswijziging is niet toegestaan.']);
        }
        if ($validated['status'] === ToeslagRequest::STATUS_GOEDGEKEURD && (! $toeslagRequest->calculation || $toeslagRequest->eligibility_status !== 'waarschijnlijk_recht')) {
            return back()->withErrors(['status' => 'Alleen een aanvraag met een volledige, geldige berekening kan worden goedgekeurd.']);
        }
        if (in_array($validated['status'], [ToeslagRequest::STATUS_AANVULLENDE_INFORMATIE, ToeslagRequest::STATUS_GOEDGEKEURD, ToeslagRequest::STATUS_AFGEWEZEN], true) && blank($validated['review_note'] ?? null)) {
            return back()->withErrors(['review_note' => 'Voeg een toelichting toe bij deze beslissing.'])->withInput();
        }

        $fromStatus = $toeslagRequest->status;
        $toeslagRequest->update([
            'status' => $validated['status'], 'review_note' => $validated['review_note'] ?? null,
            'reviewed_by' => $request->user()->id, 'reviewed_at' => now(),
        ]);
        $toeslagRequest->statusHistory()->create(['changed_by' => $request->user()->id, 'from_status' => $fromStatus, 'to_status' => $validated['status'], 'note' => $validated['review_note'] ?? null]);

        return back()->with('success', 'De aanvraagstatus is bijgewerkt.');
    }

    public function requestInformation(Request $request, ToeslagRequest $toeslagRequest): RedirectResponse
    {
        $this->authorize('review', $toeslagRequest);
        $validated = $request->validate(['body' => ['required', 'string', 'max:4000']]);

        if (! $toeslagRequest->canTransitionTo(ToeslagRequest::STATUS_AANVULLENDE_INFORMATIE)) {
            return back()->withErrors(['body' => 'Voor deze aanvraag kan geen aanvullende informatie meer worden gevraagd.']);
        }

        $fromStatus = $toeslagRequest->status;
        $toeslagRequest->messages()->create(['sender_id' => $request->user()->id, 'type' => 'informatie_verzoek', 'body' => $validated['body']]);
        $toeslagRequest->update(['status' => ToeslagRequest::STATUS_AANVULLENDE_INFORMATIE, 'reviewed_by' => $request->user()->id, 'reviewed_at' => now(), 'review_note' => $validated['body']]);
        $toeslagRequest->statusHistory()->create(['changed_by' => $request->user()->id, 'from_status' => $fromStatus, 'to_status' => ToeslagRequest::STATUS_AANVULLENDE_INFORMATIE, 'note' => $validated['body']]);

        return back()->with('success', 'Het verzoek om aanvullende informatie is verstuurd.');
    }
}
