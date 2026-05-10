<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StudentController;

Route::get('/scores', [StudentController::class, 'index']);

Route::resource('students', StudentController::class);
