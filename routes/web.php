<?php

use App\Http\Controllers\Auth\AdminAuthController;
use App\Http\Controllers\Auth\CandidateAuthController;
use App\Http\Controllers\CandidateAssessmentController;
use App\Http\Controllers\CandidateDashboardController;
use App\Http\Controllers\CandidateJobController;
use App\Http\Controllers\JobsController;
use App\Http\Controllers\QuestionsController;
use Illuminate\Support\Facades\Route;

// --------------- LOGIN REDIRECT ROUTES ----------------------------
Route::get('/login', function () {
    return redirect()->route('candidate-login');
})->name('login');

Route::get('/login', function () {
    return redirect()->route('admin-login');
})->name('login');

// --------------- GET ROUTES ----------------------------
// Home Page Route
Route::get('/', function () {
    return view('pages.home');
})->name('home');

// ========================================================================
// --------------- ADMIN GROUP NAMED ROUTES -------------------------------
// ========================================================================

Route::prefix('/admin')->group(function () {

    // ----------------------------- GET ROUTES -------------------------------

    Route::get('/login', function () {
        return view('pages.admin-login');
    })->name('admin-login');

    Route::get('/register', function () {
        return view('pages.admin-register');
    })->name('admin-register');

    Route::get('/dashboard', [JobsController::class, 'index'])->name('admin-dashboard')->middleware(['auth', 'admin']);

    Route::get('/jobs', [JobsController::class, 'list'])->name('jobs-list');

    Route::get('/jobs/{job}/edit', [JobsController::class, 'edit'])->name('jobs.edit');

    Route::get('/questions', function () {
        return view('pages.admin.questions');
    })->name('admin-questions');

    Route::get('/questions', [QuestionsController::class, 'index'])->name('admin-questions');
    Route::post('/questions', [QuestionsController::class, 'store'])->name('questions-store');
    Route::put('/questions/{question}', [QuestionsController::class, 'update'])->name('questions-update');
    Route::delete('/questions/{question}', [QuestionsController::class, 'destroy'])->name('questions-destroy');

    // ----------------------------- POST ROUTES ------------------------------

    Route::post('/login', [AdminAuthController::class, 'login'])->name('admin-login-submit');

    Route::post('/register', [AdminAuthController::class, 'register'])->name('admin-register-submit');

    Route::post('/dashboard', [AdminAuthController::class, 'logout'])->name('admin-logout');

    Route::post('/jobs', [JobsController::class, 'store'])->name('job-store');

    // ----------------------------- PUT ROUTES ------------------------------

    Route::put('/jobs/{job}', [JobsController::class, 'update'])->name('jobs.update');

    // ----------------------------- DELETE ROUTES ------------------------------

    Route::delete('/jobs/{job}', [JobsController::class, 'destroy'])->name('jobs.destroy');

});

// ========================================================================
// --------------- CANDIDATE GROUP NAMED ROUTES ---------------------------
// ========================================================================

Route::prefix('/candidate')->group(function () {

    // ----------------------------- GET ROUTES -------------------------------

    Route::get('/login', function () {
        return view('pages.candidate-login');
    })->name('candidate-login');

    Route::get('/register', function () {
        return view('pages.candidate-register');
    })->name('candidate-register');

    // Route::get('/dashboard', function () {
    //     return view('pages.candidate.candidate-dashboard');
    // })->name('candidate-dashboard')->middleware(['auth', 'candidate']);

    Route::get('/dashboard', [CandidateDashboardController::class, 'index'])->name('candidate-dashboard')->middleware(['auth', 'candidate']);
    Route::get('/jobs', [CandidateJobController::class, 'index'])->name('candidate.jobs')->middleware(['auth', 'candidate']);
    Route::post('/jobs/{job}/apply', [CandidateJobController::class, 'apply'])->name('candidate.jobs.apply')->middleware(['auth', 'candidate']);

    Route::get('/assessment/{application}/start', [CandidateAssessmentController::class, 'start'])->name('candidate.assessment.start')->middleware(['auth', 'candidate']);
    Route::get('/assessment/{testAttempt}/take', [CandidateAssessmentController::class, 'take'])->name('candidate.assessment.take')->middleware(['auth', 'candidate']);
    Route::get('/assessment/{testAttempt}/result', [CandidateAssessmentController::class, 'result'])->name('candidate.assessment.result')->middleware(['auth', 'candidate']);
    Route::post('/assessment/{testAttempt}/answer', [CandidateAssessmentController::class, 'submitAnswer'])->name('candidate.assessment.answer')->middleware(['auth', 'candidate']);
    Route::post('/assessment/{testAttempt}/submit', [CandidateAssessmentController::class, 'submitTest'])->name('candidate.assessment.submit')->middleware(['auth', 'candidate']);

    // ----------------------------- POST ROUTES ------------------------------

    Route::post('/login', [CandidateAuthController::class, 'login'])->name('candidate-login-submit');

    Route::post('/register', [CandidateAuthController::class, 'register'])->name('candidate-register-submit');

    Route::post('/dashboard', [CandidateAuthController::class, 'logout'])->name('candidate-logout');

    
});
