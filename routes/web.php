<?php

use App\Http\Controllers\ExamController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\QuestionBankController;
use App\Http\Controllers\QuestionController;
use App\Http\Controllers\SurveyController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

// Admin Routes
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [\App\Http\Controllers\Admin\DashboardController::class, 'index'])->name('dashboard');
    Route::resource('users', \App\Http\Controllers\Admin\UserController::class)->only(['index', 'edit', 'update']);
    Route::post('users/{user}/reset-password', [\App\Http\Controllers\Admin\UserController::class, 'resetPassword'])->name('users.reset-password');
});
Route::middleware(['auth', 'role:admin|teacher|participant'])->group(function () {
    Route::get('/surveys', [SurveyController::class, 'index'])->name('surveys.index');
    Route::get('/surveys/{survey}', [SurveyController::class, 'show'])->name('surveys.show');
    
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::get('/exam/{survey}', [ExamController::class, 'show'])
        ->name('exam.show');

    Route::post('/exam/{survey}/start', [ExamController::class, 'start'])
        ->name('exam.start');

    Route::get('/my-history', [ExamController::class, 'history'])
        ->name('exam.history');

    Route::get('/exam/submission/{submission}', [ExamController::class, 'take'])
        ->name('exam.take');

    Route::post('/exam/submission/{submission}', [ExamController::class, 'submit'])
        ->name('exam.submit');

    Route::get('/exam/submission/{submission}/result', [ExamController::class, 'result'])
        ->name('exam.result');
});

Route::middleware(['auth', 'role:admin|teacher'])->group(function () {
    Route::resource('surveys', SurveyController::class)->except(['index', 'show']);
    Route::resource('surveys.questions', QuestionController::class)->shallow();

    Route::get('/surveys/{survey}/leaderboard', [SurveyController::class, 'leaderboard'])
        ->name('surveys.leaderboard');

    Route::post('/surveys/{survey}/publish', [SurveyController::class, 'publish'])
        ->name('surveys.publish');

    Route::get('/surveys/{survey}/import', [SurveyController::class, 'importForm'])
        ->name('surveys.import.form');

    Route::post('/surveys/{survey}/import', [SurveyController::class, 'importStore'])
        ->name('surveys.import.store');

    Route::get('/surveys/{survey}/appearance', [SurveyController::class, 'editAppearance'])
        ->name('surveys.appearance.edit');

    Route::put('/surveys/{survey}/appearance', [SurveyController::class, 'updateAppearance'])
        ->name('surveys.appearance.update');

    Route::get('/surveys/{survey}/question-bank', [\App\Http\Controllers\SurveyQuestionBankController::class, 'index'])
        ->name('surveys.question-bank.index');

    Route::post('/surveys/{survey}/question-bank', [\App\Http\Controllers\SurveyQuestionBankController::class, 'store'])
        ->name('surveys.question-bank.store');

    Route::resource('question-bank', QuestionBankController::class)
        ->only(['index', 'create', 'store', 'edit', 'update', 'destroy']);

    Route::post('/question-bank/bulk-update', [QuestionBankController::class, 'bulkUpdate'])
        ->name('question-bank.bulk-update');

    Route::resource('question-bank-categories', \App\Http\Controllers\QuestionCategoryController::class)
        ->only(['index', 'store', 'destroy']);

    Route::resource('question-bank-tags', \App\Http\Controllers\QuestionTagController::class)
        ->only(['index', 'store', 'destroy']);

    Route::get('/question-bank/import', [QuestionBankController::class, 'importForm'])
        ->name('question-bank.import.form');

    Route::post('/question-bank/import', [QuestionBankController::class, 'importStore'])
        ->name('question-bank.import.store');
});

require __DIR__.'/auth.php';
