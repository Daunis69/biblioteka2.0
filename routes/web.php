<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BibliotekaController as B;
use Illuminate\Support\Facades\Route;

// Publiski: sākumlapu un katalogu var apskatīt ikviens (arī lasītāji)
Route::get('/', [B::class, 'sakums'])->name('sakums');
Route::get('/katalogs', [B::class, 'katalogs'])->name('katalogs');

// Pieteikšanās
Route::middleware('guest')->group(function () {
    Route::get('/ienakt', [AuthController::class, 'forma'])->name('login');
    Route::post('/ienakt', [AuthController::class, 'ienakt'])->name('login.store');
});
Route::post('/iziet', [AuthController::class, 'iziet'])->middleware('auth')->name('logout');

// Tikai pieteikušies darbinieki (administratori)
Route::middleware('auth')->group(function () {
    Route::post('/gramatas', [B::class, 'gramataSaglabat'])->name('gramatas.store');

    Route::get('/izsniegumi', [B::class, 'izsniegumi'])->name('izsniegumi');
    Route::post('/izsniegumi', [B::class, 'izsniegt'])->name('izsniegumi.store');
    Route::patch('/izsniegumi/{izsniegums}/atgriezt', [B::class, 'atgriezt'])->name('izsniegumi.atgriezt');

    Route::get('/lasitaji', [B::class, 'lasitaji'])->name('lasitaji');
    Route::post('/lasitaji', [B::class, 'lasitajsSaglabat'])->name('lasitaji.store');

    Route::get('/eksemplari', [B::class, 'eksemplari'])->name('eksemplari');
    Route::post('/eksemplari/{eksemplars}/parvietot', [B::class, 'parvietot'])->name('eksemplari.parvietot');
    Route::post('/filiales', [B::class, 'filialeSaglabat'])->name('filiales.store');

    Route::get('/vesture', [B::class, 'vesture'])->name('vesture');

    Route::post('/darba-filiale', [B::class, 'izveletiesFiliali'])->name('darba-filiale');
});
