<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SalePrintController;

//Route::view('/', 'welcome')->name('home');
Route::redirect('/', '/admin/login');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::view('dashboard', 'dashboard')->name('dashboard');
    Route::get('/sales/{sale}/print',SalePrintController::class)->name('sales.print');
});

require __DIR__.'/settings.php';
