<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/memory-check', function () {
    return ini_get('memory_limit');
});