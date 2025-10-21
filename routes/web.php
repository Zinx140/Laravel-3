<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/home', function() {
    return view('home');
});

require __DIR__.'/mahasiswa.php';
require __DIR__.'/matkul.php';

