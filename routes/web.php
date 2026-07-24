<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CommunicationController;
use App\Http\Controllers\InventoryController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ReportController;

Route::get('/', fn () => redirect()->route('login'));

Route::get('/login', fn () => view('auth.login'))->name('login');
Route::post('/login', fn () => redirect()->route('inventory.index'))->name('login.store');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
Route::get('/auth/google/redirect', [AuthController::class, 'googleRedirect'])->name('auth.google.redirect');
Route::get('/auth/google/callback', [AuthController::class, 'googleCallback'])->name('auth.google.callback');

Route::resource('inventory', InventoryController::class)->only(['index', 'store', 'update', 'destroy']);
Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
Route::get('/reports/print', [ReportController::class, 'print'])->name('reports.print');
Route::get('/communications', [CommunicationController::class, 'index'])->name('communications.index');
Route::post('/communications', [CommunicationController::class, 'store'])->name('communications.store');
Route::get('/notifications', [CommunicationController::class, 'notifications'])->name('notifications.index');
Route::patch('/notifications/{id}/read', [CommunicationController::class, 'markAsRead'])->name('notifications.read');
Route::resource('products', ProductController::class);
