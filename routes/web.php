<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StudentController;

Route::get('/', [StudentController::class, 'ViewForm'])
    ->name('home');

Route::get('/students', [StudentController::class, 'ViewStudents'])
    ->name('students.index');

Route::post('/add-student', [StudentController::class, 'addStudent']);

Route::get('/edit-student/{id}', [StudentController::class, 'editStudent']);

Route::put('/update-student/{id}', [StudentController::class, 'updateStudent']);

Route::delete('/delete-student/{id}', [StudentController::class, 'deleteStudent']);