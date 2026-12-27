<?php

use App\Livewire\Prompts\Form;
use App\Livewire\Prompts\Index;
use Illuminate\Support\Facades\Route;

Route::view('/', 'welcome')->name('home');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::view('dashboard', 'dashboard')->name('dashboard');
});

Route::livewire('/prompts', Index::class)
    ->name('prompts.index');

Route::livewire('/prompts/create', Form::class)
    ->name('prompts.create');

Route::livewire('/prompts/{template}/edit', Form::class)
    ->name('prompts.edit');

require __DIR__.'/settings.php';
