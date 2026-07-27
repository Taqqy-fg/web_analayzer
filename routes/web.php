<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AnalyzerController;

// Route Halaman Utama
Route::get('/', [AnalyzerController::class, 'index'])->name('home');

// Route Proses Scan (POST)
Route::post('/analyze', [AnalyzerController::class, 'store'])->name('scan.analyze');

// Route Halaman Detail Hasil Scan
Route::get('/scan/{id}', [AnalyzerController::class, 'show'])->name('scan.show');

Route::get('/scan/{id}/export-pdf', [AnalyzerController::class, 'exportPdf'])->name('scan.exportPdf');