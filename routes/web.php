<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\FruitController;
use App\Http\Controllers\ReportController;

use Illuminate\Support\Facades\Route;

//public route

Route::get('/', function () {
    return view('welcome');
});


//dashboard

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');


//auth routes

Route::middleware('auth')->group(function () {

   //profile(breeze default)
    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');


    
    //FRUIT SYSTEM ROUTES
   
    Route::get('/fruits', [FruitController::class, 'index'])->name('fruits.index');
    Route::get('/fruits/create', [FruitController::class, 'create'])->name('fruits.create');
    Route::post('/fruits', [FruitController::class, 'store'])->name('fruits.store');

    Route::get('/fruits/{id}', [FruitController::class, 'show'])->name('fruits.show');
    Route::get('/fruits/{id}/edit', [FruitController::class, 'edit'])->name('fruits.edit');

    Route::put('/fruits/{id}', [FruitController::class, 'update'])->name('fruits.update');
    Route::delete('/fruits/{id}', [FruitController::class, 'destroy'])->name('fruits.destroy');

    //report route

    Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
    
    Route::get('/reports/pdf', [ReportController::class, 'exportPdf'])->name('reports.pdf');
});


//breeze auth routes
require __DIR__.'/auth.php';