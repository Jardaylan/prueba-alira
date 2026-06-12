<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Route;
use Notes\Infrastructure\Http\Controllers\NoteController;

Route::prefix('notes')->group(function () {
    Route::post('/', [NoteController::class, 'store']);
    Route::get('/',  [NoteController::class, 'index']);
});
