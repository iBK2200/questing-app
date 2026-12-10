<?php

use App\Http\Controllers\CommentController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\QuestController;
use App\Http\Controllers\QuesterController;
use App\Http\Controllers\NotificationController;
use App\Http\Middleware\EnsureUserHasQuester;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/questers/create', [QuesterController::class, 'create'])->name('questers.create');
Route::post('/questers', [QuesterController::class, 'store'])->name('questers.store');

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware(['auth', EnsureUserHasQuester::class])->group(function () {
    Route::get('/quests', [QuestController::class, 'index'])->name('quests.index');
    Route::get('/quests/create', [QuestController::class, 'create'])->name('quests.create');
    Route::post('/quests', [QuestController::class, 'store'])->name('quests.store');
    Route::get('/quests/{quest}', [QuestController::class, 'show'])->name('quests.show');
    Route::get('/quests/{quest}/edit', [QuestController::class, 'edit'])->name('quests.edit');
    Route::put('/quests/{quest}', [QuestController::class, 'update'])->name('quests.update');
    Route::delete('/quests/{quest}', [QuestController::class, 'destroy'])->name('quests.destroy');
    Route::get('/quests/{quest}/questers', [QuestController::class, 'questers'])->name('quests.questers');
    Route::post('/quests/{quest}/comments', [CommentController::class, 'store'])->name('comments.store');

    Route::get('/questers/{quester}', [QuesterController::class, 'show'])->name('questers.show');

    Route::get('/comments/{comment}/edit', [CommentController::class, 'edit'])->name('comments.edit');
    Route::put('/comments/{comment}', [CommentController::class, 'update'])->name('comments.update');
    Route::delete('/comments/{comment}', [CommentController::class, 'destroy'])->name('comments.destroy');

    Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__ . '/auth.php';
