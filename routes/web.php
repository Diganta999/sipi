<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});
Route::get('/about', function () {
    return view('frontend.about');
});
Route::get('/courses', function () {
    return view('frontend.courses');
});
Route::get('/blog', function () {
    return view('frontend.blog');
});

