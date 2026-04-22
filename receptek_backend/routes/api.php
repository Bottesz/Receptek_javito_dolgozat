<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ReceptController;
use App\Http\Controllers\KategoriaController;

Route::get('/receptek',[ReceptController::class,'index']);
Route::post('/receptek',[ReceptController::class,'store']);
Route::get('/kategoriak',[KategoriaController::class,'index']);