<?php

namespace App\Http\Controllers;

use App\Models\Application;
use App\Models\TestAttempt;
use App\Models\Question;
use App\Models\Answer;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;

class CandidateAssessmentController extends Controller
{
    // Start a new test
    public function start(Application $application)
    {
        // Check if user owns this application
        if ($application->user_id !== Auth::id()) {
            abort(403, 'Unauthorized');
        }
        
        // Check if test attempt already exists
        $testAttempt = TestAttempt::where('application_id', $application->id)
            ->where('user_id', Auth::id())
            ->first();
        
        if ($testAttempt) {
            // If test is in progress, redirect to take test
            if ($testAttempt->status === 'in_progress') {
                return redirect()->route('candidate.assessment.take', $testAttempt);
            }
            // If test is completed, redirect to result
            if ($testAttempt->status === 'completed') {
                return redirect()->route('candidate.assessment.result', $testAttempt);
            }
        }
        
        // Create new test attempt
        $testAttempt = TestAttempt::create([
            'user_id' => Auth::id(),
            'test_id' => $application->job->test_id,
            'application_id' => $application->id,
            'started_at' => now(),
            'status' => 'in_progress',
        ]);
        
        return redirect()->route('candidate.assessment.take', $testAttempt);
    }
    
    // Take the test
    public function take(TestAttempt $testAttempt)
    {
        // Check if user owns this test attempt
        if ($testAttempt->user_id !== Auth::id()) {
            abort(403, 'Unauthorized');
        }
        
        // Check if test is expired
        $testDuration = $testAttempt->test->duration_minutes;
        $startTime = Carbon::parse($testAttempt->started_at);
        $endTime = $startTime->addMinutes($testDuration);
        
        if (now()->greaterThan($endTime) && $testAttempt->status === 'in_progress') {
            $testAttempt->update(['status' => 'expired']);
            return redirect()->route('candidate.assessment.result', $testAttempt);
        }
        
        // Check if test is already completed
        if ($testAttempt->status === 'completed') {
            return redirect()->route('candidate.assessment.result', $testAttempt);
        }
        
        // Get questions for this test
        $questions = Question::where('test_id', $testAttempt->test_id)
            ->orderBy('id')
            ->get();
        
        // Get current question (or first if none answered)
        $answeredQuestions = $testAttempt->answers()->pluck('question_id')->toArray();
        $currentQuestion = $questions->first(function($question) use ($answeredQuestions) {
            return !in_array($question->id, $answeredQuestions);
        });
        
        if (!$currentQuestion) {
            // All questions answered, submit test
            return $this->submitTestCalculation($testAttempt);
        }
        
        return view('pages.candidate.assessment-take', compact('testAttempt', 'questions', 'currentQuestion'));
    }
    
    // Submit answer for a question
    public function submitAnswer(Request $request, TestAttempt $testAttempt)
    {
        // Check if user owns this test attempt
        if ($testAttempt->user_id !== Auth::id()) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }
        
        $request->validate([
            'question_id' => 'required|exists:questions,id',
            'selected_option' => 'required|in:a,b,c,d',
        ]);
        
        // Get the question
        $question = Question::find($request->question_id);
        
        // Check if already answered
        $existingAnswer = Answer::where('test_attempt_id', $testAttempt->id)
            ->where('question_id', $question->id)
            ->first();
        
        if ($existingAnswer) {
            // Update existing answer
            $existingAnswer->update([
                'selected_option' => $request->selected_option,
                'is_correct' => $request->selected_option === $question->correct_option,
            ]);
        } else {
            // Create new answer
            Answer::create([
                'test_attempt_id' => $testAttempt->id,
                'question_id' => $question->id,
                'selected_option' => $request->selected_option,
                'is_correct' => $request->selected_option === $question->correct_option,
            ]);
        }
        
        // Get next question
        $questions = Question::where('test_id', $testAttempt->test_id)
            ->orderBy('id')
            ->get();
        
        $answeredQuestions = $testAttempt->answers()->pluck('question_id')->toArray();
        $nextQuestion = $questions->first(function($question) use ($answeredQuestions) {
            return !in_array($question->id, $answeredQuestions);
        });
        
        if ($nextQuestion) {
            return response()->json([
                'success' => true,
                'next_question_id' => $nextQuestion->id,
                'completed' => false
            ]);
        } else {
            // No more questions, submit test
            $this->submitTestCalculation($testAttempt);
            return response()->json([
                'success' => true,
                'completed' => true,
                'result_url' => route('candidate.assessment.result', $testAttempt),
            ]);
        }
    }
    
    // Submit the entire test
    public function submitTest(TestAttempt $testAttempt)
    {
        $this->submitTestCalculation($testAttempt);
        return redirect()->route('candidate.assessment.result', $testAttempt);
    }
    
    // Calculate and save test results
    private function submitTestCalculation(TestAttempt $testAttempt)
    {
        // Calculate total score
        $answers = $testAttempt->answers()->with('question')->get();
        
        $totalScore = 0;
        $totalMarks = 0;
        
        foreach ($answers as $answer) {
            if ($answer->is_correct) {
                $totalScore += $answer->question->marks;
            }
            $totalMarks += $answer->question->marks;
        }
        
        // Calculate percentage
        $percentage = $totalMarks > 0 ? ($totalScore / $totalMarks) * 100 : 0;
        
        // Update test attempt
        $testAttempt->update([
            'score' => $percentage,
            'status' => 'completed',
            'submitted_at' => now(),
        ]);
        
        // Update application status
        $passingScore = $testAttempt->test->passing_score;
        $application = $testAttempt->application;
        $application->update([
            'status' => $percentage >= $passingScore ? 'accepted' : 'rejected'
        ]);
    }
    
    // Show test results
    public function result(TestAttempt $testAttempt)
    {
        // Check if user owns this test attempt
        if ($testAttempt->user_id !== Auth::id()) {
            abort(403, 'Unauthorized');
        }
        
        if ($testAttempt->status !== 'completed') {
            return redirect()->route('candidate.assessment.take', $testAttempt);
        }
        
        // Get detailed results
        $answers = $testAttempt->answers()->with('question')->get();
        
        $correctAnswers = $answers->where('is_correct', true)->count();
        $incorrectAnswers = $answers->where('is_correct', false)->count();
        $totalQuestions = $testAttempt->test->questions()->count();
        
        // Calculate time taken - FIXED
        $startTime = Carbon::parse($testAttempt->started_at);
        $endTime = $testAttempt->submitted_at ? Carbon::parse($testAttempt->submitted_at) : now();
        
        // Get total seconds and convert to minutes, rounding up
        $timeTakenSeconds = $startTime->diffInSeconds($endTime);
        $timeTaken = max(1, ceil($timeTakenSeconds / 60)); // At least 1 minute
        
        return view('pages.candidate.assessment-result', compact(
            'testAttempt',
            'correctAnswers',
            'incorrectAnswers',
            'totalQuestions',
            'timeTaken',
            'answers'
        ));
    }
}