<?php

use Illuminate\Support\Facades\Route;
use Livewire\Volt\Volt;

Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::view('dashboard', 'dashboard')
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::middleware(['auth'])->group(function () {
    Route::redirect('settings', 'settings/profile');

    Volt::route('settings/profile', 'settings.profile')->name('settings.profile');
    Volt::route('settings/password', 'settings.password')->name('settings.password');
    Volt::route('settings/appearance', 'settings.appearance')->name('settings.appearance');
});

Route::group(['prefix' => 'email', 'as' => 'email.'], function () {
    Route::get('/' , [\App\Http\Controllers\EmailController::class , 'index'])->name('index');
    Route::post('/' , [\App\Http\Controllers\EmailController::class , 'send'])->name('send');
});

Route::get('test-job' , function (){
    \App\Jobs\Examplejob::dispatch('arma')->onQueue('email')->delay(now()->addSeconds(5));
    return response('ok');
})->name('test-job');

Route::get('/cart-create' , [\App\Http\Controllers\CartController::class , 'index'])->name('cart.index');

require __DIR__.'/auth.php';
