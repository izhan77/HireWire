<?php

namespace App\Http\Controllers;

use App\Models\Job;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class JobsController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|min:3|max:200|regex:/^[a-zA-Z0-9\-\.\s\&\+\#\/\(\)]+$/',
            'description' => 'required|min:3',
            'duration_minutes' => 'required|integer|min:1',
            'total_marks' => 'required|integer|min:1',
        ], [
            'title.required' => 'The title field is required.',
            'title.min' => 'The title must be at least 3 characters.',
            'title.max' => 'The title may not be greater than 200 characters.',
            'title.regex' => 'Title can only contain letters, numbers, spaces, and special characters: . & + # -',

            'description.required' => 'The description field is required.',
            'description.min' => 'The description must be at least 3 characters.',

            'duration_minutes.required' => 'Please specify the duration of the exam.',
            'duration_minutes.integer' => 'Duration must be a whole number.',
            'duration_minutes.min' => 'Duration must be at least 1 minute.',

            'total_marks.required' => 'Please specify the total marks for the exam.',
            'total_marks.integer' => 'Total marks must be a whole number.',
            'total_marks.min' => 'Total marks must be at least 1.',
        ]);

        $job = Job::create([
            'title' => $validated['title'],
            'description' => $validated['description'],
            'duration_minutes' => $validated['duration_minutes'],
            'total_marks' => $validated['total_marks'],
            'admin_id' => Auth::id(),
            'is_active' => true,
        ]);

        return redirect()->route('jobs-list')->with('success', 'Job Registration Successfull !');
    }

    public function list()
    {

        $jobs = Job::where('admin_id', Auth::id())->orderBy('created_at', 'desc')->get();

        return view('pages.admin.jobs', ['jobs' => $jobs]);
    }

    public function index()
    {
        $total_jobs = Job::where('admin_id', Auth::id())->count();

        return view('pages.admin.admin-dashboard', ['total_jobs' => $total_jobs]);
    }

    public function edit($id)
    {
        $job = Job::findOrFail($id);

        if ($job->admin_id != Auth::id()) {
            abort(403, 'Unauthorized');
        }

        return view('components.admin.jobs.job-edit', ['job' => $job]);

    }

    public function update(Request $request, $id)
    {
        $job = Job::findOrFail($id);

        // Check ownership
        if ($job->admin_id != Auth::id()) {
            abort(403, 'Unauthorized');
        }

        $validated = $request->validate([
            'title' => 'required|min:3|max:200|regex:/^[a-zA-Z0-9\-\.\s\&\+\#\/\(\)]+$/',
            'description' => 'required|min:3',
            'duration_minutes' => 'required|integer|min:1',
            'total_marks' => 'required|integer|min:1',
        ], [
            'title.required' => 'The title field is required.',
            'title.min' => 'The title must be at least 3 characters.',
            'title.max' => 'The title may not be greater than 200 characters.',
            'title.regex' => 'Title can only contain letters, numbers, spaces, and special characters: . & + # -',

            'description.required' => 'The description field is required.',
            'description.min' => 'The description must be at least 3 characters.',

            'duration_minutes.required' => 'Please specify the duration of the exam.',
            'duration_minutes.integer' => 'Duration must be a whole number.',
            'duration_minutes.min' => 'Duration must be at least 1 minute.',

            'total_marks.required' => 'Please specify the total marks for the exam.',
            'total_marks.integer' => 'Total marks must be a whole number.',
            'total_marks.min' => 'Total marks must be at least 1.',
        ]);

        $job->update($validated);

        return redirect()->route('jobs-list')->with('success', 'Job updated successfully!');
    }

    public function destroy($id)
    {
        $job = Job::where('admin_id', Auth::id())->findOrFail($id);
        $job->delete();

        return redirect()->route('jobs-list')->with('success', 'Job deleted successfully!');
    }

    
}
