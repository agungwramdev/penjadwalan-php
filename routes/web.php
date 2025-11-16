<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\OrganizationController;
use App\Http\Controllers\DepartmentController;
use App\Http\Controllers\ResourceController;
use App\Http\Controllers\ScheduleController;
use App\Http\Controllers\ScheduleGeneratorController;

// Public routes
Route::get('/', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::get('/logout', [AuthController::class, 'logout'])->name('logout');

// Protected routes (require authentication)
Route::middleware('auth')->group(function () {
    // Dashboard
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    // Organizations routes
    Route::resource('organizations', OrganizationController::class);

    // Departments routes
    Route::resource('departments', DepartmentController::class);

    // Resources routes
    Route::resource('resources', ResourceController::class);

    // Schedules routes
    Route::resource('schedules', ScheduleController::class);

    // Schedule Generator routes
    Route::resource('schedule-generators', ScheduleGeneratorController::class);
    Route::post('schedule-generators/{scheduleGenerator}/generate', [ScheduleGeneratorController::class, 'generate'])->name('schedule-generators.generate');
    Route::post('schedule-generators/{scheduleGenerator}/delete-schedules', [ScheduleGeneratorController::class, 'deleteSchedules'])->name('schedule-generators.delete-schedules');
    Route::get('schedule-generators/{scheduleGenerator}/templates', [ScheduleGeneratorController::class, 'templatesEdit'])->name('schedule-generators.templates.edit');
    Route::post('schedule-generators/{scheduleGenerator}/templates', [ScheduleGeneratorController::class, 'templatesSave'])->name('schedule-generators.templates.save');
    Route::get('organizations/{organization}/resources', [ScheduleGeneratorController::class, 'getResourcesByOrganization'])->name('organizations.resources');
});
