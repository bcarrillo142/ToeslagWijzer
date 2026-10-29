<?php

namespace App\Http\Controllers;

use App\Models\ToeslagRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(Request $request): View|RedirectResponse
    {
        if ($request->user()->isMedewerker()) return redirect()->route('medewerker.dashboard');
        if ($request->user()->isAdmin()) return redirect()->route('beheer.dashboard');

        $user = $request->user();
        $requests = $user->toeslagRequests()->with('messages')->latest()->get();

        return view('dashboard', [
            'calculations' => $user->calculations()->latest()->take(3)->get(),
            'requests' => $requests,
            'requestCounts' => collect(ToeslagRequest::statuses())->mapWithKeys(
                fn (string $label, string $status) => [$status => $requests->where('status', $status)->count()]
            ),
            'recentMessages' => $user->toeslagRequests()->with(['messages' => fn ($query) => $query->latest(), 'messages.sender'])->get()
                ->flatMap->messages->sortByDesc('created_at')->take(3),
        ]);
    }
}
