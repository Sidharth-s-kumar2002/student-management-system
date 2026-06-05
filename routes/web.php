<?php

use App\Http\Controllers\StudentsController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});


Route::get('/home', function () {
    return view('home');
});

// students routes
//Display all students
Route::get('/students', [StudentsController::class, 'index'])->name('students.index');
// route to disply the form for creating a student
Route::get('/students/create', [StudentsController::class, 'create'])->name('students.create');
//store a student in the student table
Route::post('/students', [StudentsController::class, 'store'])->name('students.store');


//Show details of a specific student by id
Route::get('/students/{student}', [StudentsController::class, 'show'])->name('students.show');

//edit on existing student
Route::get('/students/{student}/edit', [StudentsController::class, 'edit'])->name('students.edit');
//update existing student
Route::put('/students/{student}', [StudentsController::class, 'update'])->name('students.update');

//Delete a student
Route::delete('/students/{student}', [StudentsController::class, 'destroy'])->name('students.destroy');