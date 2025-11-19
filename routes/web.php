<?php

use App\Http\Controllers\CategoryController;
use App\Http\Controllers\MenuController;

Route::resource('categories', CategoryController::class);
Route::resource('menu', MenuController::class);
Route::resource('categories', CategoryController::class);
Route::resource('menus', MenuController::class);

Route::get('/dashboard', function () {
    return view('dashboard', [
        'totalMenu' => \App\Models\Menu::count(),
        'totalKategori' => \App\Models\Category::count(),
    ]);
});
