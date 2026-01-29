<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\PlagiarismController;
use App\Http\Controllers\Api\AdminController;
// <-- ajouter ceci

Route::post('/check-plagiat', [PlagiarismController::class, 'check']);

Route::get('/admin/documents', [AdminController::class, 'index']);
Route::delete('/admin/documents/{id}', [AdminController::class, 'destroy']);
Route::post('/admin/documents/{id}/reanalyze', [AdminController::class, 'reanalyze']);

Route::get('/admin/export-pdf', [PlagiarismController::class, 'exportPdf'])->name('admin.export.pdf');
