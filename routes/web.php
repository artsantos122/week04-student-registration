<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});
use App\Http\Controllers\StudentController;

Route::get('/', [StudentController::class, 'create'])->name('student.register');
Route::post('/student', [StudentController::class, 'store'])->name('student.store');
