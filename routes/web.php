<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\Dashboard\UserController;
use App\Http\Controllers\Dashboard\CategoryController;
use App\Http\Controllers\Dashboard\StimulusController;
use App\Http\Controllers\Dashboard\QuestionController;
use App\Http\Controllers\Dashboard\QuestionOptionController;
use App\Http\Controllers\Dashboard\PackageController;
use App\Http\Controllers\Dashboard\DashboardController;
use App\Http\Controllers\Exam\ExamController;

Route::get('/', function () {
    return view('index');
})->name('home');

Route::get('/locale/{lang}', function (string $lang) {
    if (in_array($lang, ['en', 'id', 'jv'])) {
        session(['locale' => $lang]);
    }
    return back();
})->name('locale.switch');

Route::middleware(['auth', \App\Http\Middleware\EnsureUserIsActive::class])->group(function () {
    Route::prefix('dashboard')->group(function () {
        Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

        Route::middleware(\App\Http\Middleware\EnsureAdminAccess::class)->group(function () {

        Route::resource('users', UserController::class);
        Route::put('users/{user}/lock', [UserController::class, 'lock'])->name('users.lock');
        Route::put('users/{user}/unlock', [UserController::class, 'unlock'])->name('users.unlock');
        Route::get('export/users', [UserController::class, 'export'])->name('users.export');
        Route::get('import/users', [UserController::class, 'importForm'])->name('users.import.form');
        Route::post('import/users', [UserController::class, 'import'])->name('users.import');

        Route::resource('categories', CategoryController::class);
        Route::get('export/categories', [CategoryController::class, 'export'])->name('categories.export');
        Route::get('import/categories', [CategoryController::class, 'importForm'])->name('categories.import.form');
        Route::post('import/categories', [CategoryController::class, 'import'])->name('categories.import');

        Route::resource('stimuli', StimulusController::class);
        Route::get('export/stimuli', [StimulusController::class, 'export'])->name('stimuli.export');
        Route::get('import/stimuli', [StimulusController::class, 'importForm'])->name('stimuli.import.form');
        Route::post('import/stimuli', [StimulusController::class, 'import'])->name('stimuli.import');

        Route::resource('questions', QuestionController::class);
        Route::get('questions/{question}/options', [QuestionController::class, 'optionsForm'])->name('questions.options.form');
        Route::post('questions/{question}/options', [QuestionController::class, 'saveOptions'])->name('questions.options.save');
        Route::get('export/questions', [QuestionController::class, 'export'])->name('questions.export');
        Route::get('export/questions/template', [QuestionController::class, 'template'])->name('questions.template');
        Route::get('import/questions', [QuestionController::class, 'importForm'])->name('questions.import.form');
        Route::post('import/questions', [QuestionController::class, 'import'])->name('questions.import');
        Route::post('import/questions/confirm', [QuestionController::class, 'confirmImport'])->name('questions.import.confirm');

        Route::resource('question-options', QuestionOptionController::class);
        Route::get('export/question-options', [QuestionOptionController::class, 'export'])->name('question-options.export');
        Route::get('import/question-options', [QuestionOptionController::class, 'importForm'])->name('question-options.import.form');
        Route::post('import/question-options', [QuestionOptionController::class, 'import'])->name('question-options.import');

        Route::resource('packages', PackageController::class);
        Route::post('packages/{package}/fill', [PackageController::class, 'fill'])->name('packages.fill');
        Route::post('packages/{package}/sections/{section}/regenerate', [PackageController::class, 'regenerateSection'])->name('packages.sections.regenerate');
        Route::delete('packages/{package}/questions/{item}', [PackageController::class, 'removeQuestion'])->name('packages.questions.remove');
        Route::post('packages/{package}/publish', [PackageController::class, 'publish'])->name('packages.publish');
        Route::post('packages/{package}/unpublish', [PackageController::class, 'unpublish'])->name('packages.unpublish');
        });

        Route::get('notifications', [NotificationController::class, 'index'])->name('notifications.index');
        Route::get('notifications/{batchId}', [NotificationController::class, 'show'])->name('notifications.show');
    });
});

Route::middleware(['auth', \App\Http\Middleware\EnsureUserIsActive::class])->group(function () {
    Route::prefix('exam')->name('exam.')->group(function () {
        Route::get('/', [ExamController::class, 'index'])->name('index');
        Route::post('packages/{package}/start', [ExamController::class, 'start'])->name('start');
        Route::get('attempts/{attempt}', [ExamController::class, 'take'])->name('take');
        Route::post('attempts/{attempt}/answer', [ExamController::class, 'answer'])->name('answer');
        Route::post('attempts/{attempt}/submit', [ExamController::class, 'submit'])->name('submit');
        Route::get('attempts/{attempt}/result', [ExamController::class, 'result'])->name('result');
        Route::get('attempts/{attempt}/download', [ExamController::class, 'download'])->name('download');
        Route::get('attempts/{attempt}/download-pdf', [ExamController::class, 'downloadPdf'])->name('download.pdf');
    });

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
require __DIR__.'/api.php';
