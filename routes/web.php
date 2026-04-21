<?php

use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\LinkController as AdminLinkController;
use App\Http\Controllers\Admin\ReportController as AdminReportController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RedirectController;
use App\Http\Controllers\ShortLinkController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::resource('links', ShortLinkController::class);
    Route::get('/links/{link}/qr', [ShortLinkController::class, 'qr'])->name('links.qr');
    Route::patch('/links/{link}/toggle', [ShortLinkController::class, 'toggle'])->name('links.toggle');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [AdminDashboardController::class, 'index'])->name('dashboard');

    Route::get('/links', [AdminLinkController::class, 'index'])->name('links.index');
    Route::get('/links/{link}', [AdminLinkController::class, 'show'])->name('links.show');
    Route::patch('/links/{link}/toggle', [AdminLinkController::class, 'toggle'])->name('links.toggle');
    Route::delete('/links/{link}', [AdminLinkController::class, 'destroy'])->name('links.destroy');

    Route::get('/users', [AdminUserController::class, 'index'])->name('users.index');
    Route::get('/users/{user}/edit', [AdminUserController::class, 'edit'])->name('users.edit');
    Route::patch('/users/{user}', [AdminUserController::class, 'update'])->name('users.update');
    Route::patch('/users/{user}/permissions', [AdminUserController::class, 'updatePermissions'])->name('users.permissions');
    Route::delete('/users/{user}', [AdminUserController::class, 'destroy'])->name('users.destroy');

    Route::get('/reports', [AdminReportController::class, 'index'])->name('reports.index');
});

require __DIR__.'/auth.php';

Route::get('/{code}', [RedirectController::class, 'redirect'])
    ->where('code', '[A-Za-z0-9]{1,10}')
    ->name('redirect');
