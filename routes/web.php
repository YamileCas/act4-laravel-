<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\DB;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/universes', function () {
    $universes = DB::table('universes')->get();
    return view('universes', compact('universes'));
});

Route::get('/superheroes', function () {
    $superheroes = DB::table('characters')->get();
    return view('superheroes', compact('superheroes'));
});

Route::get('/superpowers', function () {
    $superpowers = DB::table('superpowers')->get();
    return view('superpowers', compact('superpowers'));
});
