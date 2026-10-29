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
        $toeslagRequest->update(['status' => ToeslagRequest::STATUS_INGEDIEND]);

        return back()->with('success', 'Uw aanvullende informatie is verstuurd. De aanvraag wacht nu op beoordeling.');
    }
}
