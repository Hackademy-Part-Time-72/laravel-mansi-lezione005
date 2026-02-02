<?php

use App\Http\Controllers\PageController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PageController::class, 'homepage'])->name('homepage');
Route::post('/invia-dati-al-server', [PageController::class, 'send'])->name('invia-al-server');
