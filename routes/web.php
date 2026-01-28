<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\InterviewController;
use Illuminate\Support\Facades\Route;

// Home - Role Selection
Route::get('/', [HomeController::class, 'index'])->name('home');

// Admin Routes
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [AdminController::class, 'index'])->name('index');
    Route::get('/setup', [AdminController::class, 'setup'])->name('setup');
    Route::post('/setup', [AdminController::class, 'store'])->name('store');
    Route::get('/dashboard/{code}', [AdminController::class, 'dashboard'])->name('dashboard');
    Route::get('/results/{code}/{interviewId}', [AdminController::class, 'results'])->name('results');
    Route::post('/analyze-resume', [AdminController::class, 'analyzeResume'])->name('analyze-resume');
    Route::post('/interviews/{interviewId}/notes', [AdminController::class, 'addNote'])->name('add-note');
});

// Interview Routes (Applicant)
Route::prefix('interview')->name('interview.')->group(function () {
    Route::get('/{code}', [InterviewController::class, 'start'])->name('start');
    Route::post('/{code}/begin', [InterviewController::class, 'begin'])->name('begin');
    Route::get('/{code}/room/{interviewId}', [InterviewController::class, 'room'])->name('room');
    Route::get('/{code}/{interviewId}/first-question', [InterviewController::class, 'getFirstQuestion'])->name('first-question');
    Route::post('/{code}/{interviewId}/message', [InterviewController::class, 'sendMessage'])->name('send-message');
    Route::post('/{code}/{interviewId}/end', [InterviewController::class, 'endInterview'])->name('end');
    Route::get('/{code}/{interviewId}/messages', [InterviewController::class, 'getMessages'])->name('messages');
});
