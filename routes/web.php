<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('main');
});
Route::get("alumno",fn()=>"<h1>hola mundo</h1>");
