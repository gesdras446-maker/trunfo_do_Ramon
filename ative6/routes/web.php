<?php

use app\Http\Controllers\CardController;
use App\Models\Card;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/card', [CardController::class,'index'])->name('cards.index');
Route::get('/caeds/create', [CardController::class, 'create'])->name('cards.create');
