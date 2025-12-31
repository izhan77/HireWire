<?php

namespace App\Http\Controllers;

use App\Models\Question;
use App\Models\Test;
use App\Models\Job;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class QuestionsController extends Controller
{
    public function index()
    {
        // Get all jobs that belong to this admin
        $jobs = Job::where('admin_id', Auth::id())
            ->with(['test.questions'])
            ->get();

        // Flatten all questions from all jobs
        $questions = $jobs->flatMap(function ($job) {
            return $job->test?->questions->map(function ($question) use ($job) {
                $question->job_title = $job->title;
                $question->job_id = $job->id;
                return $question;
            }) ?? collect();
        });

        // Get all active jobs for dropdown
        $activeJobs = Job::where('admin_id', Auth::id())
            ->where('is_active', true)
            ->get();

        return view('pages.admin.questions', compact('questions', 'activeJobs'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'job_id' => 'required|exists:jobs,id',
            'question_text' => 'required|string|max:1000',
            'option_a' => 'required|string|max:500',
            'option_b' => 'required|string|max:500',
            'option_c' => 'required|string|max:500',
            'option_d' => 'required|string|max:500',
            'correct_option' => 'required|in:a,b,c,d',
            'marks' => 'required|integer|min:1'
        ], [
            'job_id.required' => 'Please select a job position',
            'job_id.exists' => 'Selected job does not exist',
            'question_text.required' => 'Question text is required',
            'option_a.required' => 'Option A is required',
            'option_b.required' => 'Option B is required',
            'option_c.required' => 'Option C is required',
            'option_d.required' => 'Option D is required',
            'correct_option.required' => 'Please select the correct answer',
            'marks.required' => 'Marks are required'
        ]);

        // Get the job and verify ownership
        $job = Job::where('id', $validated['job_id'])
            ->where('admin_id', Auth::id())
            ->firstOrFail();

        // Create or get test for this job
        if (!$job->test_id) {
            $test = Test::create([
                'title' => $job->title . ' Test',
                'description' => 'Assessment for ' . $job->title,
                'duration_minutes' => $job->duration_minutes,
                'passing_score' => 60
            ]);

            $job->update(['test_id' => $test->id]);
        }

        // Create question
        Question::create([
            'test_id' => $job->test_id,
            'question_text' => $validated['question_text'],
            'option_a' => $validated['option_a'],
            'option_b' => $validated['option_b'],
            'option_c' => $validated['option_c'],
            'option_d' => $validated['option_d'],
            'correct_option' => $validated['correct_option'],
            'marks' => $validated['marks']
        ]);

        return redirect()->route('admin-questions')->with('success', 'Question created successfully!');
    }

    public function update(Request $request, Question $question)
    {
        $validated = $request->validate([
            'job_id' => 'required|exists:jobs,id',
            'question_text' => 'required|string|max:1000',
            'option_a' => 'required|string|max:500',
            'option_b' => 'required|string|max:500',
            'option_c' => 'required|string|max:500',
            'option_d' => 'required|string|max:500',
            'correct_option' => 'required|in:a,b,c,d',
            'marks' => 'required|integer|min:1'
        ]);

        // Verify the job belongs to this admin
        $job = Job::where('id', $validated['job_id'])
            ->where('admin_id', Auth::id())
            ->firstOrFail();

        // Update question
        $question->update([
            'test_id' => $job->test_id,
            'question_text' => $validated['question_text'],
            'option_a' => $validated['option_a'],
            'option_b' => $validated['option_b'],
            'option_c' => $validated['option_c'],
            'option_d' => $validated['option_d'],
            'correct_option' => $validated['correct_option'],
            'marks' => $validated['marks']
        ]);

        return redirect()->route('admin-questions')->with('success', 'Question updated successfully!');
    }

    public function destroy(Question $question)
    {
        // Verify ownership through test and job
        $job = Job::where('test_id', $question->test_id)
            ->where('admin_id', Auth::id())
            ->first();

        if (!$job) {
            abort(403, 'Unauthorized');
        }

        $question->delete();

        return redirect()->route('admin-questions')->with('success', 'Question deleted successfully!');
    }
}