<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});
use App\Http\Controllers\Api\PlagiarismController;

Route::get('/admin/export-pdf', [PlagiarismController::class, 'exportPdf'])->name('admin.export.pdf');
