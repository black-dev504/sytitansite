<?php

use App\Livewire\AllDogs;
use App\Livewire\Bitches;
use App\Livewire\Dashboard;
use App\Livewire\Puppies;
use App\Livewire\Studs;
use App\Livewire\ViewProfile;
use Illuminate\Support\Facades\Route;

Route::view('/', 'index')->name('home');

Route::get('/all', AllDogs::class)->name('dogs');
Route::get('/studs', Studs::class)->name('dogs.studs');
Route::get('/bitches', Bitches::class)->name('dogs.bitches');
Route::get('/puppies', Puppies::class)->name('dogs.puppies');
Route::get('/profile/{dog}', ViewProfile::class)->name('dogs.view');

// Protected routes
Route::domain(config('app.admin_prefix').config('app.domain'))
    ->middleware(['auth'])->name('admin.')->group(function () {
    Route::get('/dashboard', Dashboard::class)->name('dashboard');
});
require __DIR__.'/auth.php';

