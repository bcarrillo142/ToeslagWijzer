<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PartnerController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\CalculationController;
use App\Http\Controllers\ToeslagRequestController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\MedewerkerRequestController;
use App\Http\Controllers\RequestMessageController;
use App\Http\Controllers\AdminController;

Route::view('/', 'homepage')->name('home');

Route::middleware('guest')->group(function (): void {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.store');
    Route::get('/wachtwoord-vergeten', [AuthController::class, 'showForgotPassword'])->name('password.request');
    Route::post('/wachtwoord-vergeten', [AuthController::class, 'sendResetLink'])->name('password.email');
    Route::get('/wachtwoord-reset/{token}', [AuthController::class, 'showResetPassword'])->name('password.reset');
    Route::post('/wachtwoord-reset', [AuthController::class, 'resetPassword'])->name('password.update');
    Route::get('/registreren', [AuthController::class, 'showRegister'])->name('registreren');
    Route::post('/registreren', [AuthController::class, 'register'])->name('registreren.store');
});

Route::post('/uitloggen', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

Route::get('/dashboard', DashboardController::class)->middleware('auth')->name('dashboard');
Route::middleware('auth')->group(function (): void {
    Route::get('/mijn-gegevens', [ProfileController::class, 'edit'])->name('mijn-gegevens');
    Route::put('/mijn-gegevens', [ProfileController::class, 'update'])->name('mijn-gegevens.update');
    Route::get('/wachtwoord-wijzigen', [ProfileController::class, 'editPassword'])->name('wachtwoord.edit');
    Route::put('/wachtwoord-wijzigen', [ProfileController::class, 'updatePassword'])->name('wachtwoord.update');
    Route::get('/partnergegevens', [PartnerController::class, 'edit'])->name('partnergegevens');
    Route::put('/partnergegevens', [PartnerController::class, 'update'])->name('partnergegevens.update');
    Route::delete('/partnergegevens', [PartnerController::class, 'destroy'])->name('partnergegevens.destroy');
});
Route::view('/toeslagenoverzicht', 'toeslagenoverzicht')->name('toeslagenoverzicht');
Route::get('/proefberekening', [CalculationController::class, 'create'])->name('proefberekening');
Route::view('/faq', 'faq')->name('faq');
Route::view('/over', 'over')->name('over');
Route::view('/privacy', 'privacy')->name('privacy');

Route::get('/toeslagen/{slug}', function (string $slug) {
    $allowance = config("toeslagen.allowances.$slug");

    abort_unless($allowance, 404);

    return view('toeslagen.show', [
        'slug' => $slug,
        'item' => $allowance,
    ]);
})->name('toeslagen.show');

Route::middleware('auth')->group(function (): void {
    Route::post('/proefberekening', [CalculationController::class, 'store'])->name('proefberekening.store');
    Route::get('/proefberekening/{calculation}/resultaat', [CalculationController::class, 'result'])->name('proefberekening.resultaat');
    Route::get('/nieuwe-aanvraag', [ToeslagRequestController::class, 'create'])->name('aanvragen.nieuw');
    Route::post('/nieuwe-aanvraag', [ToeslagRequestController::class, 'store'])->name('aanvragen.store');
    Route::get('/mijn-aanvragen', [ToeslagRequestController::class, 'index'])->name('aanvragen.index');
    Route::get('/aanvraagdetails/{id}', [ToeslagRequestController::class, 'show'])->name('aanvragen.details');
    Route::post('/aanvraagdetails/{toeslagRequest}/berichten', [RequestMessageController::class, 'store'])->name('aanvragen.berichten.store');
    Route::put('/aanvraagdetails/{id}/annuleren', [ToeslagRequestController::class, 'cancel'])->name('aanvragen.annuleren');
    Route::delete('/aanvraagdetails/{id}', [ToeslagRequestController::class, 'destroy'])->name('aanvragen.destroy');
});

Route::middleware(['auth', 'role:medewerker,admin'])->prefix('medewerker')->name('medewerker.')->group(function (): void {
    Route::get('/', [MedewerkerRequestController::class, 'dashboard'])->name('dashboard');
    Route::get('/aanvragen', [MedewerkerRequestController::class, 'index'])->name('aanvragen.index');
    Route::get('/aanvragen/{toeslagRequest}', [MedewerkerRequestController::class, 'show'])->name('aanvragen.show');
    Route::put('/aanvragen/{toeslagRequest}', [MedewerkerRequestController::class, 'update'])->name('aanvragen.update');
    Route::post('/aanvragen/{toeslagRequest}/informatie-verzoeken', [MedewerkerRequestController::class, 'requestInformation'])->name('aanvragen.informatie.store');
});

Route::middleware(['auth', 'role:admin'])->prefix('beheer')->name('beheer.')->group(function (): void {
    Route::get('/', [AdminController::class, 'dashboard'])->name('dashboard');
    Route::get('/gebruikers', [AdminController::class, 'users'])->name('gebruikers.index');
    Route::put('/gebruikers/{user}/rol', [AdminController::class, 'updateRole'])->name('gebruikers.rol.update');
    Route::put('/gebruikers/{user}/blokkeren', [AdminController::class, 'toggleBlocked'])->name('gebruikers.blokkeren');
    Route::delete('/gebruikers/{user}', [AdminController::class, 'destroyUser'])->name('gebruikers.destroy');
    Route::get('/aanvragen', [AdminController::class, 'requests'])->name('aanvragen.index');
    Route::get('/toeslagen', [AdminController::class, 'allowanceInformation'])->name('toeslagen.index');
    Route::put('/toeslagen/{allowanceInformation}', [AdminController::class, 'updateAllowanceInformation'])->name('toeslagen.update');
});
