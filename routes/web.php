<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Web\Auth\AuthController;


// USER ACCESS
use App\Http\Controllers\Web\HomeController;
use App\Http\Controllers\Web\UserController;

// ADMIN ACCESS
use App\Http\Controllers\Web\Admin\DashboardController;
use App\Http\Controllers\Web\Admin\UserManagementController;

// MASTER ACCESS
use App\Http\Controllers\Web\Master\MasterDashboardController;
use App\Http\Controllers\Web\Master\RoleController;
use App\Http\Controllers\Web\Master\PermissionController;
use App\Http\Middleware\CheckRole;
use Illuminate\Support\Facades\Auth;

// Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/', function () {
    return Auth::check()
        ? redirect()->route('redirect-by-role')
        : redirect()->route('login');
});

// Login Web
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login/process', [AuthController::class, 'login'])->name('web.login.process');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware(['auth', 'redirectRole'])
    ->get('/redirect-by-role', function () {
        return "Redirecting...";
    })
    ->name('redirect-by-role');


// USER AREA
Route::middleware(['auth', 'checkRole:user'])
    ->group(function () {

        Route::get('/home', [HomeController::class, 'index'])->name('home');
    });

// ADMIN AREA
Route::middleware(['auth', 'checkRole:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
        Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

        // users
        Route::get('/users/create', [UserManagementController::class, 'create'])->name('users.create');
        Route::post('/users/store', [UserManagementController::class, 'store'])->name('users.store');
        Route::get('/users', [UserManagementController::class, 'index'])->name('users.index');
        Route::get('/users/{user}/edit', [UserManagementController::class, 'edit'])->name('users.edit');
        Route::put('/users/{user}/update', [UserManagementController::class, 'update'])->name('users.update');
        Route::delete('/users/{user}/destroy', [UserManagementController::class, 'destroy'])->name('users.destroy');
        Route::get('/users/{user}/show', [UserManagementController::class, 'show'])->name('users.show');
        Route::get('/users/{user}/profile', [UserManagementController::class, 'profile'])->name('users.profile');
    });


// MASTER AREA
Route::middleware(['auth', 'checkRole:master'])
    ->prefix('master')
    ->name('master.')
    ->group(function () {

        // Route::get('/dashboard', [MasterDashboardController::class, 'index'])->name('dashboard');

        // // Role Manager
        // Route::resource('roles', RoleController::class);

        // // Permission Manager
        // Route::resource('permissions', PermissionController::class);
    });
