<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TestController;
use App\Http\Controllers\QuestionController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\SubjectController;
use App\Http\Controllers\Admin\TestAdminController;

Route::get('/', [HomeController::class, 'index'])->name('home.index');
Route::get('/tests', [TestController::class, 'index'])->name('tests.index');
Route::get('/tests/{id}', [QuestionController::class, 'show'])->name('tests.show');
Route::get('/create', [TestController::class, 'create']);
Route::get('/update', [TestController::class, 'update']);
Route::get('/delete', [TestController::class, 'delete']);
Route::post('/tests/{id}/check', [QuestionController::class, 'check'])->name('tests.check');
Route::get('/subjects', [SubjectController::class, 'index'])->name('subjects.index');
Route::get('/subjects/{id}', [SubjectController::class, 'show'])->name('subjects.show');

Auth::routes();

Route::get('/auth', [App\Http\Controllers\HomeController::class, 'index'])->name('auth');
Route::middleware('auth')->group(function () {
    Route::get('/results', [App\Http\Controllers\ResultController::class, 'index'])
        ->name('results.index');
        });

        //Админ
Route::middleware(['auth', 'admin'])->prefix('admin')->group(function () {
    Route::get('/tests', [TestAdminController::class, 'index'])->name('admin.tests.index');
    Route::get('/tests/create', [TestAdminController::class, 'create'])->name('admin.tests.create');
    Route::post('/tests', [TestAdminController::class, 'store'])->name('admin.tests.store');
    Route::get('/tests/{id}/edit', [TestAdminController::class, 'edit'])->name('admin.tests.edit');
    Route::put('/tests/{id}', [TestAdminController::class, 'update'])->name('admin.tests.update');
    Route::delete('/tests/{id}', [TestAdminController::class, 'destroy'])->name('admin.tests.destroy');

    Route::post('/tests/{test}/questions', [TestAdminController::class, 'addQuestion'])->name('admin.tests.addQuestion');
    Route::delete('/questions/{question}', [TestAdminController::class, 'deleteQuestion'])->name('admin.questions.delete');
    Route::post('/questions/{question}/answers', [TestAdminController::class, 'addAnswer'])->name('admin.questions.addAnswer');
    Route::delete('/answers/{answer}', [TestAdminController::class, 'deleteAnswer'])->name('admin.answers.delete');

});
