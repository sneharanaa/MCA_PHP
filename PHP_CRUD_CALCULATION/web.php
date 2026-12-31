<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LoanController;
use App\Http\Controllers\EmischeduleController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/loan' , [LoanController::class , 'create']);
Route::post('/store/loan' , [LoanController::class , 'store']);
Route::get('/emis/{id}' , [EmischeduleController::class , 'index']);
