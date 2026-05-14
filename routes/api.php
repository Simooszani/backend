<?php

use App\Http\Controllers\CasesController;
use App\Http\Controllers\SuspectsController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::get('/cases',[CasesController::class,'index']);
Route::put('/cases/{id}',[CasesController::class,'update']);

Route::get('/suspects',[SuspectsController::class,'index']);
Route::post('/suspects',[SuspectsController::class,'store']);