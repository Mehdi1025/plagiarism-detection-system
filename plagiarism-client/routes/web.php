<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});
use App\Http\Controllers\PlagiarismClientController;

Route::get('/check', [PlagiarismClientController::class, 'form']);
Route::post('/check', [PlagiarismClientController::class, 'submit'])->name('client.check');
use App\Http\Controllers\AdminClientController;

Route::get('/admin', [AdminClientController::class, 'dashboard'])->name('admin.dashboard');
Route::delete('/admin/{id}', [AdminClientController::class, 'delete'])->name('admin.delete');
