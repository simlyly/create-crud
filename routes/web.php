<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\TeacherController;
use App\Http\Controllers\HelloController;

Route::get('/', function () {
    return view('welcome');
});

// Redirect /teacher ទៅ /teachers (បើមានអ្នកវាយ /teacher)
Route::redirect('/teacher', '/teachers');

// Teachers routes
Route::get('/teachers', [TeacherController::class, 'index'])->name('teachers.index');
Route::get('/teachers/create', [TeacherController::class, 'create'])->name('teachers.create');
Route::post('/teachers', [TeacherController::class, 'store'])->name('teachers.store');
Route::get('/teachers/{id}/edit', [TeacherController::class, 'edit'])->name('teachers.edit');
Route::put('/teachers/{id}', [TeacherController::class, 'update'])->name('teachers.update');
Route::delete('/teachers/{id}', [TeacherController::class, 'destroy'])->name('teachers.destroy');

// Students routes
Route::resource('students', StudentController::class);

// Routes សាកល្បង / ចាស់ៗ
// Route::get('/hello/{name}', [HelloController::class, 'greet']);
// Route::get('/hello', function () {
//     return 'Hello NU students';
// });
// Route::get('/hi', function () {
//     return view('hi');
// });
// Route::get('/sum/{a}/{b}', function ($a, $b) {
//     $total = $a + $b;
//     return "<h1>Total = $total</h1>";
// });
// Route::get('/cv', [StudentController::class, 'cv'])->name('cv');