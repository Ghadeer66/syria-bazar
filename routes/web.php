<?php

use Illuminate\Support\Facades\Route;

Route::get('/lang/{locale}', function ($locale) {
    if (in_array($locale, ['en', 'ar'])) {
        session(['locale' => $locale]);
    }
    return redirect('/');
})->name('lang.switch');

Route::get('/locale', function () {
    return app()->getLocale();
});

Route::get('/{any}', function () {
    return view('welcome');
})->where('any', '.*');
