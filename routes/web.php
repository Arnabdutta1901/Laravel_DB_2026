<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\StudentController;
Route::get('/', function () {
    return view('welcome');
});

Route::get('users',[UserController::class,'getUsers']);
// Controller With Model
route::get('students',[StudentController::class,'getStudent']);