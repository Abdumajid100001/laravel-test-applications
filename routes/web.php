<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('admin.layouts.app');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');
Route::resource('questions', \App\Http\Controllers\QuestionController::class);
Route::resource('shortanswerquestion', \App\Http\Controllers\ShortAnswerQuestionController::class);
Route::resource('truefalsequestion', \App\Http\Controllers\TrueFalseQuestionController::class);
Route::resource('variants', \App\Http\Controllers\VariantController::class);

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
