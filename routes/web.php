<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\StudentController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    if (Auth::check()) {
        return redirect('/students');
    } else {
        return redirect('/login');
    }
});

Route::middleware(['auth'])->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::resource('contacts', ContactController::class);

    Route::get('/student/create', [StudentController::class, 'create']);
    Route::post('/student', [StudentController::class, 'store']);

    Route::get(
        'courses/search',
        [CourseController::class, 'search']
    )->name('courses.search');

    Route::resource('courses', CourseController::class);

    Route::get(
        '/students/data',
        [StudentController::class, 'data']
    )->name('students.data');

    Route::resource('students', StudentController::class);
});

Route::middleware(['guest'])->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});
