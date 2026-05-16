<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/about', function () {
    return "ini adalah halaman about";
});

Route::get('/user/{id}', function ($id) {
    return "halaman user dengan ID: $id";
});

Route::get('/post/{slug}', function ($slug) {
    return "halaman post: $slug";
});

Route::get('/product/{category}/{id}', function ($category, $id) {
    return "produk kategori $category dengan ID: $id";
});