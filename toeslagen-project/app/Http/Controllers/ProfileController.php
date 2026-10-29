<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProfileController extends Controller
{
    public function edit(Request $request): View
    {
        return view('mijn-gegevens', ['user' => $request->user()]);
    }

    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email,'.$request->user()->id],
            'address' => ['nullable', 'string', 'max:255'],
            'city' => ['nullable', 'string', 'max:255'],
            'annual_income' => ['nullable', 'integer', 'min:0', 'max:99999999'],
            'household_size' => ['nullable', 'integer', 'min:0', 'max:20'],
        ]);
        $request->user()->update($validated);
        return back()->with('success', 'Uw gegevens zijn opgeslagen.');
    }

    public function editPassword(): View
    {
        return view('wachtwoord-wijzigen');
    }

    public function updatePassword(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'current_password' => ['required', 'current_password:web'],
            'password' => ['required', 'confirmed', 'string', 'min:8'],
        ]);

        $request->user()->update(['password' => $validated['password']]);

        return back()->with('success', 'Uw wachtwoord is gewijzigd.');
    }
}
