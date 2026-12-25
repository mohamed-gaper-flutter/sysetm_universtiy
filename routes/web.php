<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\DoctoerController;
use App\Http\Controllers\TeachingAssistantController;
use Illuminate\Support\Facades\Route;
//sart Register
Route::get('/', [RegisterController::class, 'register'])->name('RegisterController.register');
Route::get('/login', [RegisterController::class, 'login'])->name('RegisterController.login');


//start student
Route::get('/student', [StudentController::class, 'index'])->name('StudentController.index');
Route::get('/student_courses', [StudentController::class, 'courses'])->name('StudentController.courses');
Route::get('/student_community', [StudentController::class, 'community'])->name('StudentController.community');
Route::get('/student_lectures', [StudentController::class, 'lectures'])->name('StudentController.lectures');
Route::get('/student_materials', [StudentController::class, 'materials'])->name('StudentController.materials');
Route::get('/student_schedu', [StudentController::class, 'schedu'])->name('StudentController.schedu');

//start Doctoer
Route::get('/Doctoer', [DoctoerController::class, 'index'])->name('Doctoer.index');

//start Admin
Route::get('admin', [AdminController::class, 'index'])->name('AdminController.index');
// Route::get('create_admin', [AdminController::class, 'create'])->name('AdminController.create');

// Route::post('store',[AdminController::class,'store'])->name('AdminController.store');
//start TeachingAssistant
Route::get('TeachingAssistant', [TeachingAssistantController::class, 'index'])->name('TeachingAssistantController.index');