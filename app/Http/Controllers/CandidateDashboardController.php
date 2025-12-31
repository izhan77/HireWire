<?php

namespace App\Http\Controllers;

use App\Models\Application;
use App\Models\Job;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CandidateDashboardController extends Controller
{
    public function index()
    {
        $userId = Auth::id();
        
        // Get all applications for this user with their related data
        $applications = Application::with([
            'job', 
            'job.test', 
            'job.test.questions', 
            'testAttempt'
        ])
        ->where('user_id', $userId)
        ->orderBy('created_at', 'desc')
        ->get();
        
        // Count statistics
        $availableCount = $applications->where('status', 'pending')->count();
        $inProgressCount = $applications->filter(function($app) {
            return $app->testAttempt && $app->testAttempt->status === 'in_progress';
        })->count();
        $completedCount = $applications->filter(function($app) {
            return $app->testAttempt && $app->testAttempt->status === 'completed';
        })->count();
        
        // Get all active jobs for the "Find Jobs" page
        $jobs = Job::with('test')
            ->where('is_active', true)
            ->whereDoesntHave('applications', function($query) use ($userId) {
                $query->where('user_id', $userId);
            })
            ->get();
        
        return view('pages.candidate.candidate-dashboard', compact(
            'applications',
            'availableCount',
            'inProgressCount',
            'completedCount',
            'jobs'
        ));
    }
}