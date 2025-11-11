<?php

use App\Http\Controllers\ContactController;
use App\Livewire\AllDogs;
use App\Livewire\Bitches;
use App\Livewire\ContactUs;
use App\Livewire\Dashboard;
use App\Livewire\DogList;
use App\Livewire\Dogs;
use App\Livewire\ManageDog;
use App\Livewire\Puppies;
use App\Livewire\Sales;
use App\Livewire\Studs;
use App\Livewire\ViewInvoice;
use App\Livewire\ViewProfile;
use Illuminate\Support\Facades\Route;

Route::view('/', 'index')->name('home');

Route::get('/all', AllDogs::class)->name('dogs');
Route::get('/studs', Studs::class)->name('dogs.studs');
Route::get('/bitches', Bitches::class)->name('dogs.bitches');
Route::get('/puppies', Puppies::class)->name('dogs.puppies');
Route::get('/profile/{dog}', ViewProfile::class)->name('dogs.view');
Route::resource('contact', ContactController::class)->only(['index', 'store']);


// Protected routes
Route::domain(config('app.admin_prefix').config('app.domain'))
    ->middleware(['auth'])->name('admin.')->group(function () {
    Route::get('/dashboard', Dashboard::class)->name('dashboard');
    Route::get('/dogs', DogList::class)->name('dogs.list');
    Route::get('/dogs/sales', Sales::class)->name('dogs.sales');
    Route::get('/dogs/manage/{dog}', ManageDog::class)->name('dogs.manage');

    Route::get('/invoice/{dog}', ViewInvoice::class)->name('dog.invoice');
});
require __DIR__.'/auth.php';

