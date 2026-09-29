<?php

use Illuminate\Support\Facades\Route;

Route::view('/', 'homepage')->name('home');

Route::view('/login', 'login')->name('login');
Route::view('/registreren', 'registreren')->name('registreren');

Route::view('/dashboard', 'dashboard')->name('dashboard');
Route::view('/mijn-gegevens', 'mijn-gegevens')->name('mijn-gegevens');
Route::view('/partnergegevens', 'partnergegevens')->name('partnergegevens');
Route::view('/toeslagenoverzicht', 'toeslagenoverzicht')->name('toeslagenoverzicht');

Route::view('/nieuwe-aanvraag', 'nieuwe-aanvraag')->name('aanvragen.nieuw');
Route::view('/mijn-aanvragen', 'mijn-aanvragen')->name('aanvragen.index');
Route::view('/aanvraagdetails', 'aanvraagdetails')->name('aanvragen.details');
