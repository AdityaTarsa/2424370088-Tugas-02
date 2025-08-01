<?php

use Illuminate\Support\Facades\Route;
Route::get('/', function () { return view('login'); });
route::get('/lupapassword', function () {
    return view('lupapassword');
});
route::get('/login', function () {
    return view('login');
});
route::get('/buatakun', function () {
    return view('buatakun');
});