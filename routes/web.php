<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AnalyzerController;
use App\Http\Controllers\AuthController;

// --- ROUTES AUTH (Login & Logout) ---
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Route Proses Analisis via AJAX (tanpa auth biar fetch() jalan di hosting)
Route::get('/scan/{id}/process', [AnalyzerController::class, 'process'])->name('scan.process');

// --- ROUTES APPS (Harus Login / Protected by Middleware Auth) ---
Route::middleware(['auth'])->group(function () {
    // Route Halaman Utama (Dashboard)
    Route::get('/', [AnalyzerController::class, 'index'])->name('home');

    // Route Proses Scan URL (POST)
    Route::post('/analyze', [AnalyzerController::class, 'store'])->name('scan.analyze');

    // Route Halaman Detail Hasil Scan
    Route::get('/scan/{id}', [AnalyzerController::class, 'show'])->name('scan.show');

    // Route Export Laporan PDF
    Route::get('/scan/{id}/export-pdf', [AnalyzerController::class, 'exportPdf'])->name('scan.exportPdf');

    // Route Export Laporan Microsoft Word (.doc)
    Route::get('/scan/{id}/export-word', [AnalyzerController::class, 'exportWord'])->name('scan.exportWord');
});