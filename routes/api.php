<?php

use App\Http\Controllers\NoteController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;


// Task
Route::prefix('/notes')->group(function() {
    Route::get('/', [NoteController::class, 'list']);
    Route::post('/', [NoteController::class, 'store']);
    Route::put('/{note}', [NoteController::class, 'update']);
    Route::delete('/{note}', [NoteController::class, 'delete']);
});
