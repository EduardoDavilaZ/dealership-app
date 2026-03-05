<?php

use App\Http\Controllers\CarController;
use App\Http\Middleware\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
})->name('home');

// Pages

Route::prefix('cars')->name('cars.')->group(function () {
    Route::get('/used', [CarController::class, 'getUsedCarsWithOffer'])            ->name('used');
    Route::get('/new', [CarController::class, 'getNewCarsWithOffer'])              ->name('new');

    Route::get('/used/offer', [CarController::class, 'getUsedCarsWithOffer'])      ->name('used.offer');
    Route::get('/used/no_offer', [CarController::class, 'getUsedCarsWithoutOffer'])->name('used.no_offer');

    Route::get('/new/offer', [CarController::class, 'getNewCarsWithOffer'])        ->name('new.offer');
    Route::get('/new/no_offer', [CarController::class, 'getNewCarsWithoutOffer'])  ->name('new.no_offer');
});



// Actions
Route::middleware(Auth::class)->prefix('admin')->group(function () {

    // CRUD de Coches
    Route::get('/cars', [CarController::class, 'index'])           ->name('car.index');
    Route::post('/car/edit', [CarController::class, 'edit'])       ->name('car.edit.post');
    Route::get('/car/edit', [CarController::class, 'edit'])        ->name('car.edit');
    Route::put('/car/update', [CarController::class, 'update'])    ->name('car.update');
    Route::get('/car/create', [CarController::class, 'create'])    ->name('car.create');
    Route::post('/car/store', [CarController::class, 'store'])     ->name('car.store');
    Route::delete('/car/delete', [CarController::class, 'delete']) ->name('car.delete');


    // CRUD de Colores (Estructura para cuando lo hagas)
    /*Route::get('/colors', [ColorController::class, 'index'])->name('colors.index');
    Route::get('/colors/create', [ColorController::class, 'create'])->name('colors.create');*/
    // ... resto de rutas de colores

    // Lo mismo para Makes y Models...
});
