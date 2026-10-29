<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(Request $request): View|RedirectResponse
    {
        if ($request->user()->isMedewerker()) return redirect()->route('medewerker.dashboard');
        if ($request->user()->isAdmin()) return redirect()->route('beheer.dashboard');

        return view('dashboard', ['calculations' => $request->user()->calculations()->latest()->take(3)->get()]);
    }
}
