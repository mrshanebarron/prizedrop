<?php

use App\Http\Controllers\CompetitionController;
use Illuminate\Support\Facades\Route;

Route::get('/', [CompetitionController::class, 'index'])->name('home');
Route::get('/competitions', [CompetitionController::class, 'index'])->name('competitions.index');
Route::get('/competitions/{competition:slug}', [CompetitionController::class, 'show'])->name('competitions.show');
Route::post('/competitions/{competition}/purchase', [CompetitionController::class, 'purchase'])->name('competitions.purchase');
Route::get('/orders/{order}/confirmation', [CompetitionController::class, 'confirmation'])->name('orders.confirmation');
Route::get('/winners', [CompetitionController::class, 'winners'])->name('winners.index');
