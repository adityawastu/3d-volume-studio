<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BalanceController;
use App\Http\Controllers\CalculatorController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ExpenseController;
use App\Http\Controllers\IncomeController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\SettingController;
use App\Http\Controllers\StudioLogoController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/studio-logo/{version}.png', [StudioLogoController::class, 'show'])
    ->where('version', '[a-f0-9]{64}')
    ->withoutMiddleware('web')
    ->name('studio-logo.show');

// Auth routes (guest only)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login']);
});

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

// Protected routes (auth required)
Route::middleware('auth')->group(function () {
    // dashboard (Super admin only, admin diarahkan ke orders)
    Route::get('/', [DashboardController::class, 'index'])
        ->name('dashboard');

    // kalkulator (Super Admin & Admin)
    Route::get('/calculator', [CalculatorController::class, 'index'])
        ->name('calculator.index');
    Route::get('/calculator/create', [CalculatorController::class, 'create'])
        ->name('calculator.create');
    Route::get('/calculator/{calculation}', [CalculatorController::class, 'show'])
        ->whereNumber('calculation')
        ->name('calculator.show');
    Route::post('/calculator', [CalculatorController::class, 'calculate'])
        ->name('calculator.calculate');

    // orders (Super Admin & Admin)
    Route::get('/orders', [OrderController::class, 'index'])
        ->name('orders.index');
    Route::patch('/orders/{calculation}/fix', [OrderController::class, 'fix'])
        ->name('orders.fix');
    Route::patch('/orders/{calculation}/cancel', [OrderController::class, 'cancel'])
        ->name('orders.cancel');
    Route::patch('/orders/{calculation}/print-status', [OrderController::class, 'updatePrintStatus'])
        ->name('orders.print-status.update');

    // Khusus Super Admin (Keuangan & Pengaturan)
    Route::middleware('super_admin')->group(function () {
        // finance
        Route::get('/finance/balance', [BalanceController::class, 'index'])
            ->name('finance.balance.index');

        Route::get('/finance/expenses', [ExpenseController::class, 'index'])
            ->name('finance.expenses.index');
        Route::post('/finance/expenses', [ExpenseController::class, 'store'])
            ->name('finance.expenses.store');
        Route::patch('/finance/expenses/{expense}', [ExpenseController::class, 'update'])
            ->name('finance.expenses.update');
        Route::delete('/finance/expenses/{expense}', [ExpenseController::class, 'destroy'])
            ->name('finance.expenses.destroy');

        Route::get('/finance/incomes', [IncomeController::class, 'index'])
            ->name('finance.incomes.index');
        Route::post('/finance/incomes', [IncomeController::class, 'store'])
            ->name('finance.incomes.store');
        Route::patch('/finance/incomes/{income}', [IncomeController::class, 'update'])
            ->name('finance.incomes.update');
        Route::delete('/finance/incomes/{income}', [IncomeController::class, 'destroy'])
            ->name('finance.incomes.destroy');

        // Settings
        Route::redirect('/settings', '/settings/calculator')->name('settings.index');
        Route::get('/settings/calculator', [SettingController::class, 'calculator'])
            ->name('settings.calculator');
        Route::put('/settings/calculator', [SettingController::class, 'updateCalculator'])
            ->name('settings.calculator.update');
        Route::get('/settings/studio', [SettingController::class, 'studio'])
            ->name('settings.studio');
        Route::put('/settings/studio', [SettingController::class, 'updateStudio'])
            ->name('settings.studio.update');
        Route::put('/settings/studio/logo', [StudioLogoController::class, 'update'])
            ->name('settings.studio.logo.update');
        Route::get('/settings/finance', [SettingController::class, 'finance'])
            ->name('settings.finance');
        Route::put('/settings/finance', [SettingController::class, 'updateFinance'])
            ->name('settings.finance.update');

        // Pengguna & Tim
        Route::get('/settings/users', [UserController::class, 'index'])
            ->name('settings.users');
        Route::post('/settings/users', [UserController::class, 'store'])
            ->name('settings.users.store');
        Route::put('/settings/users/{user}', [UserController::class, 'update'])
            ->name('settings.users.update');
        Route::patch('/settings/users/{user}/toggle-status', [UserController::class, 'toggleStatus'])
            ->name('settings.users.toggle-status');
        Route::delete('/settings/users/{user}', [UserController::class, 'destroy'])
            ->name('settings.users.destroy');

        // Profil Saya
        Route::put('/settings/profile', [UserController::class, 'updateProfile'])
            ->name('settings.profile.update');
        Route::put('/settings/profile/password', [UserController::class, 'updatePassword'])
            ->name('settings.profile.password');
    });
});
