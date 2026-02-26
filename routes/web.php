<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('pages.home');
});

Route::get('/about_us', function () {
    return view('pages.about_us2');
});

Route::get('/contact_us', function () {
    return view('pages.contact_us');
});

Route::get('/announcement', function () {
    return view('pages.announcement');
});

Route::get('/portfolio', function () {
    return view('pages.portfolio');
});

Route::get('/training', function () {
    return view('pages.training');
});
