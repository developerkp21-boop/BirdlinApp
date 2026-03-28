<?php

use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;

Route::view('/', 'index')->name('home');

Route::middleware(['redirect'])->group(function (): void {
    Route::get('login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('login', [AuthController::class, 'login'])->name('login.attempt');
});
Route::post('logout', [AuthController::class, 'logout'])->name('logout');
// =========================Client Routes===========================================================//
Route::prefix('client')->name('client.')->middleware(['auth', 'role:client'])->group(function (): void {
    Route::view('/', 'client.dashboard')->name('dashboard');
    Route::view('/dashboard', 'client.dashboard')->name('dashboard.page');
    Route::view('/calls', 'client.callhitory')->name('calls');
    Route::view('/bookings', 'client.booking')->name('bookings');
    Route::view('/analytics', 'client.analytics')->name('analytics');
    Route::view('/leads', 'client.leads')->name('leads');
    Route::view('/billing', 'client.billing')->name('billing');
    Route::view('/notifications', 'client.notification')->name('notifications');
    Route::view('/settings', 'client.setting')->name('settings');
});
// =================================Agent Routes===========================================================//
Route::prefix('agent')->name('agent.')->middleware(['auth', 'role:agent'])->group(function (): void {
    Route::view('/', 'agent.dashboard')->name('dashboard');
    Route::view('/dashboard', 'agent.dashboard')->name('dashboard.page');
    Route::view('/workspace', 'agent.workspace')->name('workspace');
    Route::view('/leads', 'agent.leads')->name('leads');
    Route::view('/calls', 'agent.calls')->name('calls');
    Route::view('/bookings', 'agent.bookings')->name('bookings');
    Route::view('/performance', 'agent.performance')->name('performance');
    Route::view('/settings', 'agent.settings')->name('settings');
});
// ============================Admin Routes===========================================================//
Route::prefix('admin')->name('admin.')->middleware(['auth', 'role:admin'])->group(function (): void {
    Route::view('/', 'admin.dashboard')->name('dashboard');
    Route::view('/dashboard', 'admin.dashboard')->name('dashboard.page');
    Route::view('/clients', 'admin.clients')->name('clients');
    Route::view('/agents', 'admin.agents')->name('agents');
    Route::view('/logs', 'admin.logs')->name('logs');
    Route::view('/revenue', 'admin.revenue')->name('revenue');
    Route::view('/qa', 'admin.qa')->name('qa');
    Route::view('/reports', 'admin.reports')->name('reports');
    Route::view('/integrations', 'admin.integrations')->name('integrations');
    Route::view('/settings', 'admin.settings')->name('settings');
});
