<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Models\Menu;
use App\Http\Controllers\AdminMenuController;

// HALAMAN PUBLIK
Route::get('/', function () {
    return view('home');
})->name('home');

Route::get('/menu', function () {
    $menus = Menu::latest()->paginate(8);
    return view('menu', compact('menus'));
})->name('menu');

// DETAIL MENU
Route::get('/menu/{id}', function ($id) {
    $menu = Menu::findOrFail($id);
    return view('menu-detail', compact('menu'));
})->name('menu.detail');

Route::get('/about', function () {
    return view('about');
})->name('about');

Route::get('/contact', function () {
    return view('contact');
})->name('contact');

// LOGIN
Route::get('/login', [AuthController::class, 'showLogin'])
    ->name('login');

Route::post('/login', [AuthController::class, 'login'])
    ->name('login.process');

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

// HALAMAN ADMIN
Route::middleware('auth')->prefix('admin')->name('admin.')->group(function () {

    Route::get('/dashboard', function () {
        return view('admin.dashboard');
    })->name('dashboard');

    Route::get('/menu/export-pdf', [AdminMenuController::class, 'exportPdf'])
        ->name('menu.exportPdf');

    Route::resource('menu', AdminMenuController::class)->except(['show']);

});
