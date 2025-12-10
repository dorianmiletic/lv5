<?php

use App\Http\Controllers\TaskController;
use App\Http\Controllers\ApplicationController;
use App\Http\Controllers\AdminController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

// Početna stranica
Route::get('/', function () {
    return view('welcome');
});

Route::middleware(['auth', 'verified'])->group(function () {

    // Dashboard
    Route::get('/dashboard', fn() => view('dashboard'))->name('dashboard');

    // ==================== ADMIN PANEL ====================
    Route::get('/admin/users', function () {
        if (!Auth::user()->isAdmin()) abort(403);
        return app(AdminController::class)->users();
    })->name('admin.users');

    Route::patch('/admin/users/{user}/role', function (\App\Models\User $user) {
        if (!Auth::user()->isAdmin()) abort(403);
        return app(AdminController::class)->updateRole(request(), $user);
    })->name('admin.updateRole');

    // ==================== ZAVRŠNI RADOVI ====================
    Route::get('/tasks', [TaskController::class, 'index'])->name('tasks.index');

    // Samo nastavnik može dodavati radove
    Route::get('/tasks/create', function () {
        if (!Auth::user()->isNastavnik()) abort(403);
        return app(TaskController::class)->create();
    })->name('tasks.create');

    Route::post('/tasks', function () {
        if (!Auth::user()->isNastavnik()) abort(403);
        return app(TaskController::class)->store(request());
    })->name('tasks.store');

    // Pregled prijava na svoj rad
    Route::get('/tasks/{task}/applications', function ($task) {
        $task = \App\Models\Task::findOrFail($task);
        if ($task->nastavnik_id !== Auth::id()) abort(403);
        return app(TaskController::class)->applications($task);
    })->name('tasks.applications');

    // ==================== PRIJAVE STUDENATA ====================
    Route::post('/applications', function () {
        if (!Auth::user()->isStudent()) abort(403);
        return app(ApplicationController::class)->store(request());
    })->name('applications.store');

    Route::patch('/applications/{application}', function ($application) {
        $application = \App\Models\Application::findOrFail($application);
        if ($application->task->nastavnik_id !== Auth::id()) abort(403);
        return app(ApplicationController::class)->update(request(), $application);
    })->name('applications.update');

});

// Auth rute (login, register, logout, itd.)
require __DIR__.'/auth.php';