<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PropertyController;

Route::get('/', [PropertyController::class, 'index'])->name('home');
Route::get('/statistiques', [PropertyController::class, 'stats'])->name('properties.stats');

Route::get('/demandes', [PropertyController::class, 'visitRequests'])
    ->name('visit-requests.index');

Route::post('/properties/{property}/visit-request', [PropertyController::class, 'storeVisitRequest'])
    ->name('properties.visit-request');

Route::resource('properties', PropertyController::class);
