<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\OwnerController;
use App\Http\Controllers\CarController;
use App\Http\Controllers\CarPhotoController;

Route::middleware(['setLocale'])->group(function () {

    Route::get('/', function () {
        return redirect('/owners');
    });

    Route::get('/lang/{locale}', function ($locale) {
        if (in_array($locale, ['en', 'ru'])) {
            session(['locale' => $locale]);
        }

        return redirect()->back();
    })->name('lang.switch');

    Auth::routes([
        'reset' => false,
        'verify' => false,
        'confirm' => false,
    ]);

    Route::resource('owners', OwnerController::class);

    Route::resource('cars', CarController::class);

    Route::middleware(['auth', 'role:admin'])->group(function () {
        Route::delete('/owners/{owner}', [OwnerController::class, 'destroy'])->name('owners.destroy');
        Route::delete('/cars/{car}', [CarController::class, 'destroy'])->name('cars.destroy');
    });

    Route::delete('/photos/{id}', [CarPhotoController::class, 'destroy'])->name('photos.delete');
});
