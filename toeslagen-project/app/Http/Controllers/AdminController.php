<?php

namespace App\Http\Controllers;

use App\Models\AllowanceInformation;
use App\Models\ToeslagRequest;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AdminController extends Controller
{
    public function dashboard(): View
    {
        return view('beheer.dashboard', ['userCount' => User::count(), 'requestCount' => ToeslagRequest::count(), 'medewerkerCount' => User::where('role', User::ROLE_MEDEWERKER)->count()]);
    }

    public function users(Request $request): View
    {
        return view('beheer.gebruikers', ['users' => User::query()->latest()->paginate(20)]);
    }

    public function updateRole(Request $request, User $user): RedirectResponse
    {
        abort_if($user->is($request->user()), 422, 'U kunt uw eigen rol niet wijzigen.');
        $validated = $request->validate(['role' => ['required', Rule::in([User::ROLE_USER, User::ROLE_MEDEWERKER, User::ROLE_ADMIN])]]);
        $user->forceFill(['role' => $validated['role']])->save();

        return back()->with('success', 'De rol van '.$user->name.' is bijgewerkt.');
    }

    public function toggleBlocked(Request $request, User $user): RedirectResponse
    {
        abort_if($user->is($request->user()), 422, 'U kunt uw eigen account niet blokkeren.');
        $user->update(['is_blocked' => ! $user->is_blocked]);

        return back()->with('success', $user->is_blocked ? 'Het account is geblokkeerd.' : 'Het account is gedeblokkeerd.');
    }

    public function destroyUser(Request $request, User $user): RedirectResponse
    {
        abort_if($user->is($request->user()), 422, 'U kunt uw eigen account niet verwijderen.');
        abort_if($user->isAdmin() && User::where('role', User::ROLE_ADMIN)->count() <= 1, 422, 'De laatste beheerder kan niet worden verwijderd.');
        $user->delete();

        return back()->with('success', 'Het gebruikersaccount en gekoppelde gegevens zijn verwijderd.');
    }

    public function requests(Request $request): View
    {
        $status = $request->string('status')->toString();
        abort_unless($status === '' || array_key_exists($status, ToeslagRequest::statuses()), 404);
        $requests = ToeslagRequest::query()->with('user:id,name,email', 'reviewer:id,name')->when($status !== '', fn ($query) => $query->where('status', $status))->latest()->paginate(20)->withQueryString();

        return view('beheer.aanvragen', ['requests' => $requests, 'statuses' => ToeslagRequest::statuses(), 'selectedStatus' => $status]);
    }

    public function allowanceInformation(): View
    {
        return view('beheer.toeslagen', ['information' => AllowanceInformation::orderBy('name')->get()]);
    }

    public function updateAllowanceInformation(Request $request, AllowanceInformation $allowanceInformation): RedirectResponse
    {
        $validated = $request->validate(['name' => ['required', 'string', 'max:255'], 'category' => ['required', 'string', 'max:255'], 'intro' => ['required', 'string', 'max:2000']]);
        $allowanceInformation->update($validated);

        return back()->with('success', 'De toeslaginformatie is bijgewerkt.');
    }
}
