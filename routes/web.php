<?php

use App\Http\Controllers\LibraryController;
use Illuminate\Support\Facades\Route;

Route::get('/', [LibraryController::class,'index']);
Route::get('/library',[LibraryController::class,'index'])
->name('library.index');
Route::post('/library',[LibraryController::class,'process'])
->name('library.process');

