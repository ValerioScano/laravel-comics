<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('homepage');
})-> name("homepage");

Route::get("/comic", function() {
    return view("comicpage");
})-> name("comicpage");
