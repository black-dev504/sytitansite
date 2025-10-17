<?php

use App\Livewire\Login;
use Illuminate\Support\Facades\Route;

Route::domain('admin.'.config('app.domain'))->prefix('auth')->middleware('guest')->group(function () {
    Route::get('login', Login::class)->name('login');
});


