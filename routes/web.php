<?php

use App\Http\Controllers\CredencialController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', DashboardController::class)
    ->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/credenciais/novo', [CredencialController::class, 'create'])->name('credenciais.create');
    Route::post('/credenciais/enviar', [CredencialController::class, 'store'])->name('credenciais.store');
    Route::get('/credenciais/meus-pedidos', [CredencialController::class, 'index'])->name('credenciais.index');
});

Route::get('/admin/estudantes', [CredencialController::class, 'listEstudantes'])->name('admin.estudantes');
Route::get('/credencial/{id}/pdf', [CredencialController::class, 'downloadPDF'])->name('credencial.pdf');
Route::patch('/admin/credenciais/{id}/status', [CredencialController::class, 'updateStatus'])->name('admin.credenciais.status');

require __DIR__ . '/auth.php';
