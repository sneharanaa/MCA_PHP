<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BookController;

Route::get('/', function () {
    return view('welcome');
});

//display
Route::get("/index", [BookController::class , 'index']);
//insert
Route::post("/store", [BookController::class , 'store']);
//show
Route::get("/books/{id}", [BookController::class , 'show']);
//destroy
Route::delete("/books/{id}", [BookController::class , 'destroy']);
//edit pr click karta data tya pass thase
Route::get("/books/{id}/edit", [BookController::class , 'edit']);
//update karva
Route::put("/books/{id}", [BookController::class , 'update']);
