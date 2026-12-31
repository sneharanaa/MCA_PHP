<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\EquipmentController;
use App\Http\Controllers\BookingController;

Route::get('/', [LoginController::class,'showlogin']);
Route::post('/login' , [LoginController::class , 'login']);
Route::get('/logout' , [LoginController::class , 'logout']);

//equipment
Route::get('/index' , [EquipmentController::class , 'index']);
Route::get('/add' , [EquipmentController::class , 'create']);
Route::post('/store' , [EquipmentController::class , 'store']);
Route::get('/equipment/{id}/edit' , [EquipmentController::class , 'edit']);
Route::put('/equipment/{id}' , [EquipmentController::class , 'update']);
Route::delete('/equipment/{id}' , [EquipmentController::class , 'destroy']);

//booking
Route::get('/booking' , [BookingController::class , 'index']);
Route::post('/addbook' , [BookingController::class , 'store']);
Route::get('/editbooking/{id}/edit' , [BookingController::class , 'edit']);
Route::put('/updatebooking/{id}' , [BookingController::class , 'update']);
Route::delete('/deletebooking/{id}' , [BookingController::class , 'destroy']);
