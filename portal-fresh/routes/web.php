<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\JobController;
use App\Http\Controllers\ApplicationController;
use App\Http\Controllers\DashboardController;

/*
|--------------------------------------------------------------------------
| Web Routes — Elevate Workforce Solutions Job Portal
|--------------------------------------------------------------------------
|
| MVC Role: Routes map incoming HTTP requests to the correct Controller method.
| They are the entry point of the request cycle:
|   Browser → Route → Controller → Model → View → Browser
|
*/

// ============================================================
// PUBLIC ROUTES (no authentication required)
// ============================================================

Route::get('/', function () {
    $featuredJobs = \App\Models\Job::with('company')->active()->latest()->take(6)->get();
    return view('home', compact('featuredJobs'));
})->name('home');

// Job Listings (public browsing — meets assignment requirement for job listing display)
Route::get('/jobs',          [JobController::class, 'index'])->name('jobs.index');
Route::get('/jobs/{job}',    [JobController::class, 'show'])->name('jobs.show');

// ============================================================
// AUTHENTICATION ROUTES
// ============================================================

// Show forms (GET) — only for guests
Route::middleware('guest')->group(function () {
    Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
    Route::get('/login',    [AuthController::class, 'showLoginForm'])->name('login');
});

// Form submissions (POST)
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login',    [AuthController::class, 'login']);

// Logout (POST — CSRF protected, never GET)
Route::post('/logout', [AuthController::class, 'logout'])
     ->middleware('auth')
     ->name('logout');

// ============================================================
// AUTHENTICATED ROUTES (all require login)
// ============================================================

Route::middleware('auth')->group(function () {

    // Dashboard — DashboardController shows different view based on role
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // --- JOB CRUD (Company users only) ---
    Route::middleware('role:company')->group(function () {
        Route::get('/jobs/create',        [JobController::class, 'create'])->name('jobs.create');
        Route::post('/jobs',              [JobController::class, 'store'])->name('jobs.store');
        Route::get('/jobs/{job}/edit',    [JobController::class, 'edit'])->name('jobs.edit');
        Route::put('/jobs/{job}',         [JobController::class, 'update'])->name('jobs.update');
        Route::delete('/jobs/{job}',      [JobController::class, 'destroy'])->name('jobs.destroy');

        // Update application status (company reviewing applicants)
        Route::patch('/applications/{application}/status',
            [ApplicationController::class, 'updateStatus']
        )->name('applications.updateStatus');
    });

    // --- JOB APPLICATIONS (Jobseeker users only) ---
    Route::middleware('role:jobseeker')->group(function () {
        Route::post('/jobs/{job}/apply', [ApplicationController::class, 'store'])->name('jobs.apply');
    });
});
