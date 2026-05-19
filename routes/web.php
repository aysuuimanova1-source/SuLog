<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\FileController;
use App\Http\Controllers\FolderController;

Route::get('/', [FileController::class, 'index'])->name('files.index');

Route::post('/files/upload', [FileController::class, 'store'])->name('files.store');
Route::get('/files/download/{id}', [FileController::class, 'download'])->name('files.download');
Route::post('/files/share/{id}', [FileController::class, 'share'])->name('files.share');
Route::delete('/files/delete/{id}', [FileController::class, 'destroy'])->name('files.destroy');

Route::post('/folders/store', [FolderController::class, 'store'])->name('folders.store');
Route::delete('/folders/delete/{id}', [FolderController::class, 'destroy'])->name('folders.destroy');