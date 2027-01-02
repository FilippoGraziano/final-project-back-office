<?php

use App\Http\Controllers\ProfileController;
use App\Models\Pokemon;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {

    // $pokemon = Pokemon::where('id', 20)->first()->load('types');
    // dd($pokemon->types);

    $response = Http::get('https://pokeapi.co/api/v2/location/70/')->json();
    // $response = Http::get('https://pokeapi.co/api/v2/pokemon/1/encounters')->json();
    dd($response);

    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
