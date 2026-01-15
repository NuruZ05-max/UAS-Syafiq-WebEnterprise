<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;

// Main Routes
Route::get('/', [AdminController::class, 'dashboard'])->name('dashboard');
Route::get('/admin/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');
Route::get('/admin/jurnal', [AdminController::class, 'jurnal'])->name('admin.jurnal');
Route::get('/admin/report', [AdminController::class, 'report'])->name('admin.report');
Route::get('/admin/users', [AdminController::class, 'users'])->name('admin.users');

// Auth Routes
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.post');
Route::get('/forgot-password', [AuthController::class, 'showForgotPassword'])->name('forgot.password');
Route::post('/forgot-password', [AuthController::class, 'forgotPassword'])->name('forgot.password.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');