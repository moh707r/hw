<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\AuthController;

Route::view('/dashboard','dashboard')->middleware('auth');


Route::get('/index', function () {
    return view('index');
})->name('dashboard');


Route::get('/profile', function () {
    return view('pages.profile');
})->name('profile');

Route::controller(ProductController::class)->prefix('products')->group(function() {
    Route::get('', 'index')->name('products');
    Route::get('create', 'create')->name('products.create');
    Route::post('store','store')->name('products.store');
    Route::get('show/{id}', 'show')->name('products.show');
    Route::get('edit/{id}', 'edit')->name('products.edit');
    Route::put('edit/{id}', 'update')->name('products.update');
    Route::delete('destroy/{id}', 'destroy')->name('products.destroy');

});

Route::get('/settings', function () {
    return view('pages.settings');
})->name('settings');


Route::get('/invoice', function () {
    return view('pages.invoice');
})->name('invoice');


Route::get('/blank', function () {
    return view('pages.blank');
})->name('blank');


Route::get('/auth/sign-in', function () {
    return view('pages.sign-in');
})->name('auth.signin');

Route::get('/auth/sign-up', function () {
    return view('pages.sign-up');
})->name('auth.signup');


Route::get('/charts', function () {
    return view('charts.chartjs');
})->name('charts');


Route::get('/forms', function () {
    return view('forms.basic-inputs');
})->name('forms');

Route::get('/icons', function () {
    return view('icons.feather');
})->name('icons');

Route::get('/google', function () {
    return view('maps.google');
})->name('google');

Route::get('/alerts', function () {
    return view('form.alerts');
})->name('alerts');

Route::get('/buttons', function () {
    return view('form.buttons');
})->name('buttons');

Route::get('/cards', function () {
    return view('form.cards');
})->name('cards');

Route::get('/general', function () {
    return view('form.general');
})->name('general');

Route::get('/grid', function () {
    return view('form.grid');
})->name('grid');

Route::get('/typography', function () {
    return view('form.typography');
})->name('typography');
Route::get('/', function () {
    return view('welcome');
});
