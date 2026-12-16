<?php

use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\MarkController;
use App\Http\Controllers\Admin\StudentController;
use App\Http\Controllers\Admin\SubjectController;
use App\Http\Controllers\Frontend\MarksheetController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Public Frontend Routes (Student Marksheet Portal)
|--------------------------------------------------------------------------
*/
Route::get('/', [MarksheetController::class, 'index'])->name('home');
Route::post('/marksheet/search', [MarksheetController::class, 'search'])->name('marksheet.search');
Route::get('/marksheet/{rollNumber}', [MarksheetController::class, 'show'])->name('marksheet.show');
Route::get('/results', [MarksheetController::class, 'results'])->name('results.index');

/*
|--------------------------------------------------------------------------
| Admin Panel Routes
|--------------------------------------------------------------------------
*/
Route::prefix('admin')->name('admin.')->group(function () {
    Route::middleware('guest')->group(function () {
        Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
        Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
    });

    Route::middleware(['auth', 'admin'])->group(function () {
        Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
        Route::get('/', fn () => redirect()->route('admin.dashboard'));
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

        Route::resource('students', StudentController::class);
        Route::resource('subjects', SubjectController::class)->except(['show']);

        Route::get('/marks', [MarkController::class, 'index'])->name('marks.index');
        Route::get('/marks/{student}/edit', [MarkController::class, 'edit'])->name('marks.edit');
        Route::put('/marks/{student}', [MarkController::class, 'update'])->name('marks.update');
        Route::delete('/marks/entry/{mark}', [MarkController::class, 'destroy'])->name('marks.destroy');
    });
});
