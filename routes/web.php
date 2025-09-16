<?php

use App\Http\Controllers\Auth\EmployeeWebAuthController;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;
use App\Http\Controllers\DashboardController;

Route::get('/', function () {
    return Inertia::render('Welcome');
})->name('home');

Route::middleware(['auth.user-or-employee'])->group(function () {
    
});


Route::get('funcionarios', function () {
    return Inertia::render('EmployeesPage');
})->middleware(['auth', 'verified'])->name('sales');

Route::get('setores', function () {
    return Inertia::render('SectorsPage');
})->middleware(['auth', 'verified'])->name('sales');


Route::prefix('funcionario')->name('employee.')->group(function () {
    // Rotas públicas (guest)
    Route::middleware('guest:employee')->group(function () {
        Route::get('login', [EmployeeWebAuthController::class, 'showLogin'])
            ->name('login');
        Route::post('login', [EmployeeWebAuthController::class, 'login']);
    });

    Route::middleware('auth:employee')->group(function () {
        Route::get('dashboard', [DashboardController::class, 'index'])
            ->name('dashboard');
        
        Route::get('change-password', [EmployeeWebAuthController::class, 'showChangePassword'])
            ->name('change-password');
        Route::post('change-password', [EmployeeWebAuthController::class, 'changePassword']);
        
        Route::get('verify-email', [EmployeeWebAuthController::class, 'showVerifyEmail'])
            ->name('verify-email');
        Route::post('verify-email', [EmployeeWebAuthController::class, 'verifyEmail']);
        
        Route::post('logout', [EmployeeWebAuthController::class, 'logout'])
            ->name('logout');
    });
});



require __DIR__.'/settings.php';    
require __DIR__.'/auth.php';
