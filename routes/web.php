<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\{
    ProfileController,
    MenuController,
    DashboardController,
    CategoryController
};
use App\Http\Middleware\AdminMiddleware;

/*
|--------------------------------------------------------------------------
| Landing Page
|--------------------------------------------------------------------------
*/
Route::get('/', function () {
    return Auth::check()
        ? redirect()->route('dashboard')
        : view('landing');
})->name('landing');

/*
|--------------------------------------------------------------------------
| Dashboard (Login Required)
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {

    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

    /*
    |--------------------------------------------------------------------------
    | Profile
    |--------------------------------------------------------------------------
    */
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
/*
|-------------------------------------------------------------------------- 
| Menu (SEMUA USER LOGIN)
|-------------------------------------------------------------------------- 
*/
Route::get('/menus', [MenuController::class, 'index'])->name('menus.index');

/*
|-------------------------------------------------------------------------- 
| ADMIN AREA
|-------------------------------------------------------------------------- 
*/
Route::middleware(AdminMiddleware::class)->group(function () {

    Route::get('/menus/create', [MenuController::class, 'create'])
        ->name('menus.create');

    Route::post('/menus', [MenuController::class, 'store'])
        ->name('menus.store');

    Route::get('/menus/{menu}/edit', [MenuController::class, 'edit'])
        ->name('menus.edit');

    Route::put('/menus/{menu}', [MenuController::class, 'update'])
        ->name('menus.update');

    Route::delete('/menus/{menu}', [MenuController::class, 'destroy'])
        ->name('menus.destroy');
});

/* TARUH PALING BAWAH */
Route::get('/menus/{menu}', [MenuController::class, 'show'])
    ->name('menus.show');

});

require __DIR__.'/auth.php';
