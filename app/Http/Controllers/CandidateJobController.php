<?php

namespace App\Http\Controllers;

use App\Models\Job;
use App\Models\Application;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CandidateJobController extends Controller
{
    public function index()
    {
        $userId = Auth::id();
        
        $jobs = Job::with('test')
            ->where('is_active', true)
            ->whereDoesntHave('applications', function($query) use ($userId) {
                $query->where('user_id', $userId);
            })
            ->get();
            
        $appliedJobs = Job::with('test')
            ->whereHas('applications', function($query) use ($userId) {
                $query->where('user_id', $userId);
            })
            ->get();
            
        return view('pages.candidate.jobs', compact('jobs', 'appliedJobs'));
    }
    
    public function apply(Job $job)
    {
        $userId = Auth::id();
        
        // Check if already applied
        $existingApplication = Application::where('user_id', $userId)
            ->where('job_id', $job->id)
            ->first();
            
        if ($existingApplication) {
            return redirect()->route('candidate-dashboard')
                ->with('error', 'You have already applied to this job.');
        }
        
        // Create application
        $application = Application::create([
            'user_id' => $userId,
            'job_id' => $job->id,
            'status' => 'pending',
            'applied_at' => now(),
        ]);
        
        return redirect()->route('candidate-dashboard')
            ->with('success', 'Application submitted successfully! You can now start the test.');
    }
}