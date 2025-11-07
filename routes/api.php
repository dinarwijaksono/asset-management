<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\CategoryController;

Route::get('/user', [AuthController::class, 'user'])->middleware('auth:sanctum');

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

Route::post('/category', [CategoryController::class, 'store'])->middleware('auth:sanctum');
Route::get('/category', [CategoryController::class, 'index'])->middleware('auth:sanctum');
Route::put('/category/{id}', [CategoryController::class, 'update'])->middleware('auth:sanctum');
Route::delete('/category/{id}', [CategoryController::class, 'destroy'])->middleware('auth:sanctum');
