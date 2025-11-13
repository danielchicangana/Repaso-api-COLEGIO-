<?php

use App\Http\Controllers\MessageController;
use App\Http\Controllers\StudentController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::get('messages', [MessageController::class,'index'])->name('api.v1.messages.index');
 Route::post('messages', [MessageController::class,'store'])->name('api.v1.messages.store');
 Route::get('messages/{message}', [MessageController::class,'show'])->name('api.v1.messages.show');

 Route::get('students', [StudentController::class,'index'])->name('api.v1.students.index');
 Route::post('students', [StudentController::class,'store'])->name('api.v1.students.store');
 Route::get('students/{student}', [StudentController::class,'show'])->name('api.v1.students.show');