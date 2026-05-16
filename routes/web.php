<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\SubjectsController;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',
])->group(function () {
    Route::get('/dashboard', function () {
    if (auth()->user()->is_admin || auth()->user()->role === 'admin') {
        return redirect()->route('admin.users.index');
    }

    return view('dashboard');
})->name('dashboard');

    Route::resource('users', UserController::class);
    Route::resource('subjects', SubjectsController::class);

    Route::delete('users/{id}/force-delete', [UserController::class, 'forceDelete'])->name('users.forceDelete');
    Route::patch('users/{id}/restore', [UserController::class, 'restore'])->name('users.restore');
    Route::get('users/deleteds', [UserController::class, 'deleteds'])->name('users.deleteds');

    Route::get('/admin/usuarios', [AdminController::class, 'index'])
    ->middleware(['auth', 'admin']) 
    ->name('admin.users.index');

    Route::post('/enroll', [UserController::class, 'enroll'])->name('users.enroll');


});

Route::get('/admin/login', function () {
    return view('auth.admin-login');
})->name('admin.login');