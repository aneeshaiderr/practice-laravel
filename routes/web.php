
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PostController;
use App\Http\Controllers\Rolecontroller;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\TeacherController;
use App\Http\Controllers\Usercontroller;




Route::resource('/user', UserController::class);
Route::resource('student', StudentController::class);
Route::resource('teacher',TeacherController::class);
Route::resource('post',PostController::class);
Route::resource('role',Rolecontroller::class);
