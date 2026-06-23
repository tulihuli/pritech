<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\IssueController;
use App\Http\Controllers\TagController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\IssueUserController;

// Fallback login simulation route for the Authorization Policy Requirement
Route::get('/login-as-owner', function () {
    $owner = \App\Models\User::first();
    auth()->login($owner);
    return redirect('/projects')->with('success', 'Logged in as Project Owner: ' . $owner->name);
})->name('login');

Route::middleware(['auth'])->group(function () {
    // Core Crud Resource Infrastructure
    Route::resource('projects', ProjectController::class);
    Route::resource('issues', IssueController::class);
    Route::resource('tags', TagController::class)->only(['index', 'store']);

    // Core AJAX Feature Endpoints
    Route::get('/issues/{issue}/comments', [CommentController::class, 'index'])->name('comments.index');
    Route::post('/issues/{issue}/comments', [CommentController::class, 'store'])->name('comments.store');
    Route::post('/issues/{issue}/tags/sync', [TagController::class, 'sync'])->name('issues.tags.sync');

    // Advanced Bonus AJAX Feature Endpoints
    Route::post('/issues/{issue}/assignees/sync', [IssueUserController::class, 'sync'])->name('issues.assignees.sync');
});