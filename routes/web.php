<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\StudentController;

Route::get('/', function () {
    return view('welcome');
});


// Public routes
// 1. Show forms
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');

// 2. Process forms
Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
Route::post('/register', [AuthController::class, 'register'])->name('register.submit');



Route::middleware(['authcheck'])->group(function(){
Route::get('/logout', [AuthController::class, 'logout'])->name('logout');

Route::get('/students', [StudentController::class, 'showStudents'])->name('student.index');
Route::get('/students/create', [StudentController::class, 'add'])->name('student.create');
Route::post('/students/store', [StudentController::class, 'createData'])->name('student.store');
Route::get('/students/edit/{slug}', [StudentController::class, 'edit'])->name('student.edit');
Route::post('/students/update/{slug}', [StudentController::class, 'update'])->name('student.update');
Route::get('/students/delete/{slug}', [StudentController::class, 'destroy'])->name('student.delete');


});


