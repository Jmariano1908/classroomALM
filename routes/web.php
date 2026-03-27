<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\SubjectController;
use App\Http\Controllers\SubjectDetailController;
use App\Http\Controllers\AssignmentController;


Route::get('/', function () {
    return view('home');
});



Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});


Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');
    

     Route::get('/teacher/courses', [SubjectController::class, 'index'])->name('teacher.courses');
     
     Route::middleware('auth')->group(function () {
         Route::get('/admin/students', [AdminController::class, 'studentsIndex'])->name('admin.students.index');
         Route::post('/admin/students', [AdminController::class, 'studentsStore'])->name('admin.students.store');
     });


    Route::get('/subjects/{subject}', [SubjectDetailController::class, 'show'])->name('subjects.show');
    Route::post('/subjects/{subject}/students', [SubjectDetailController::class, 'addStudent'])->name('subjects.addStudent');

    
    Route::resource('assignments', AssignmentController::class)->shallow();
});

