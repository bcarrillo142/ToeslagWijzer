<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PartnerController extends Controller
{
    public function edit(Request $request): View
    {
        return view('partnergegevens', ['partner' => $request->user()->partner]);
    }

    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['nullable', 'email', 'max:255'],
            'annual_income' => ['nullable', 'integer', 'min:0', 'max:99999999'],
        ]);

        $request->user()->partner()->updateOrCreate([], $validated);

        return back()->with('success', 'De partnergegevens zijn opgeslagen.');
    }

    public function destroy(Request $request): RedirectResponse
    {
        $request->user()->partner()->delete();

        return back()->with('success', 'De partnergegevens zijn verwijderd.');
    }
}
