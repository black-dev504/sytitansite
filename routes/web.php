<?php

use App\Livewire\AllDogs;
use App\Livewire\Bitches;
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
