<?php
/*bài 1*/
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StudentController;

Route::get('/students',
[StudentController::class,'index']);

Route::get('/students/create',
[StudentController::class,'create']);

Route::post('/students',
[StudentController::class,'store']);

Route::get('/students/delete/{id}',
[StudentController::class,'delete']);
/*bài 2*/
use App\Http\Controllers\ProductController;

Route::get('/products',[ProductController::class,'index']);

Route::get('/products/create',
[ProductController::class,'create']);

Route::post('/products/store',
[ProductController::class,'store']);

Route::get('/products/delete/{id}',
[ProductController::class,'delete']);
/*bài 3*/
use App\Http\Controllers\CourseController;

Route::get('/students3',[CourseController::class,'students']);

Route::get('/courses',[CourseController::class,'courses']);

Route::get('/enroll',[CourseController::class,'enrollForm']);

Route::post('/enroll/store',[CourseController::class,'storeEnroll']);

Route::get('/enrollments',[CourseController::class,'enrollments']);