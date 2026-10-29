<?php

namespace App\Http\Controllers;

use App\Models\ToeslagRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class RequestMessageController extends Controller
{
    public function store(Request $request, ToeslagRequest $toeslagRequest): RedirectResponse
    {
        $this->authorize('respond', $toeslagRequest);
        $validated = $request->validate(['body' => ['required', 'string', 'max:4000']]);
        $toeslagRequest->messages()->create(['sender_id' => $request->user()->id, 'type' => 'aanvullende_informatie', 'body' => $validated['body']]);
        $toeslagRequest->update(['status' => ToeslagRequest::STATUS_IN_BEHANDELING]);
        $toeslagRequest->statusHistory()->create(['changed_by' => $request->user()->id, 'from_status' => ToeslagRequest::STATUS_AANVULLENDE_INFORMATIE, 'to_status' => ToeslagRequest::STATUS_IN_BEHANDELING, 'note' => 'Burger heeft aanvullende informatie verstuurd.']);

        return back()->with('success', 'Uw aanvullende informatie is verstuurd. De aanvraag is opnieuw in behandeling.');
    }
}
