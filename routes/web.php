<?php

use App\Livewire\Prompts\Index;
use Illuminate\Support\Facades\Route;

Route::view('/', 'welcome')->name('home');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::view('dashboard', 'dashboard')->name('dashboard');
});

Route::livewire('/prompts', Index::class)
    ->name('prompts.index');

require __DIR__.'/settings.php';
