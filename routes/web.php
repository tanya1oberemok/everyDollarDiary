<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\StorageFileController;
use App\Http\Controllers\TestController;
use App\Http\Controllers\TrustpilotReviewController;
use App\Http\Controllers\TrustpilotUploadController;
use Illuminate\Foundation\Application;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::get('/', function () {
    return Inertia::render('Welcome', [
        'canLogin' => Route::has('login'),
        'canRegister' => Route::has('register'),
        'laravelVersion' => Application::VERSION,
        'phpVersion' => PHP_VERSION,
    ]);
});

Route::get('/dashboard', function () {
    return Inertia::render('Dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::get('/trustpilot-upload', [TrustpilotUploadController::class, 'index'])->name('trustpilot_upload.index');
    Route::post('/trustpilot-upload', [TrustpilotUploadController::class, 'store'])->name('trustpilot_upload.store');

    Route::get('/trustpilot-reviews', [TrustpilotReviewController::class, 'index'])->name('trustpilot_review.index');
    Route::post('/trustpilot-reviews/parse/{trustpilotSource}', [TrustpilotReviewController::class, 'parse'])->name('trustpilot_review.parse');
    Route::get('/trustpilot-reviews/{trustpilotSource}', [TrustpilotReviewController::class, 'show'])->name('trustpilot_review.show');

    Route::get('/storage-file/{path}', [StorageFileController::class, 'show'])->where('path', '.*');
});

require __DIR__ . '/auth.php';
