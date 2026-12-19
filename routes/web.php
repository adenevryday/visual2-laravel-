<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\OfferingController;
use App\Http\Controllers\KrsController;
use App\Http\Controllers\ApprovalController;
use App\Http\Controllers\GradeController;
use App\Http\Controllers\KhsController;
use App\Http\Controllers\DashboardController;
Route::view('/', 'home');
Route::middleware('guest')->group(function () {
    Route::get('/login',[AuthController::class,'form'])->name('login');
    Route::post('/login',[AuthController::class,'login'])->name('login.submit');
});
Route::post('/logout',[AuthController::class,'logout'])
    ->middleware('auth')->name('logout');
Route::get('/dashboard',DashboardController::class)
    ->middleware('auth')->name('dashboard');
Route::middleware(['auth','role:admin'])->prefix('admin')
    ->group(function () {
    Route::get('/users',[UserController::class,'index'])->name('users.index');
    Route::post('/users',[UserController::class,'store'])->name('users.store');
    Route::resource('courses',CourseController::class)
        ->only(['index','store','edit','update','destroy']);
    Route::get('/offerings',[OfferingController::class,'index'])
        ->name('offerings.index');
    Route::post('/offerings',[OfferingController::class,'store'])
        ->name('offerings.store');
    Route::get('/approvals',[ApprovalController::class,'index'])
        ->name('approvals.index');
    Route::put('/approvals/{enrollment}',[ApprovalController::class,'update'])
        ->name('approvals.update');
});
Route::middleware(['auth','role:mahasiswa'])->prefix('mahasiswa')
    ->group(function () {
    Route::get('/krs',[KrsController::class,'index'])->name('krs.index');
    Route::post('/krs',[KrsController::class,'store'])->name('krs.store');
    Route::delete('/krs/{enrollment}',[KrsController::class,'destroy'])
        ->name('krs.destroy');
    Route::get('/khs',[KhsController::class,'index'])->name('khs.index');
});
Route::middleware(['auth','role:dosen'])->prefix('dosen')->group(function () {
    Route::get('/classes',[GradeController::class,'index'])
        ->name('teaching.index');
    Route::get('/classes/{offering}',[GradeController::class,'show'])
        ->name('teaching.show');
    Route::post('/enrollments/{enrollment}/grade',[GradeController::class,'store'])
        ->name('grades.store');
});