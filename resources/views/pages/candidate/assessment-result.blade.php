{{-- resources/views/pages/candidate/assessment-result.blade.php --}}
<x-layouts.candidate_dashboard title="Assessment Result - HireWire">
    <div class="min-h-screen bg-neutral">
        <main class="container mx-auto px-4 py-8">
            {{-- Congratulations Card --}}
            <div class="max-w-4xl mx-auto">
                <div class="text-center mb-12">
                    <div class="w-24 h-24 bg-gradient-primary rounded-full flex items-center justify-center mx-auto mb-6">
                        <svg class="w-12 h-12 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    <h1 class="text-4xl font-bold text-foreground mb-3">Congratulations!</h1>
                    <p class="text-xl text-muted-foreground">You have successfully completed the assessment</p>
                </div>

                {{-- Test Info Card --}}
                <div class="rounded-lg border bg-card text-card-foreground shadow-card border-border mb-8">
                    <div class="p-8">
                        <h2 class="text-2xl font-bold text-foreground mb-6 text-center">{{ $testAttempt->test->title }}</h2>
                        
                        {{-- Score Circle --}}
                        <div class="flex flex-col items-center mb-8">
                            <div class="relative w-48 h-48 mb-6">
                                {{-- Background circle --}}
                                <svg class="w-full h-full transform -rotate-90" viewBox="0 0 100 100">
                                    {{-- Background track --}}
                                    <circle cx="50" cy="50" r="45" stroke="#e5e7eb" stroke-width="10" fill="none"/>
                                    {{-- Progress circle --}}
                                    @php
                                        $circumference = 2 * pi() * 45;
                                        $strokeDashoffset = $circumference - ($testAttempt->score / 100) * $circumference;
                                    @endphp
                                    <circle cx="50" cy="50" r="45" stroke="url(#gradient)" stroke-width="10" fill="none"
                                            stroke-dasharray="{{ $circumference }}"
                                            stroke-dashoffset="{{ $strokeDashoffset }}"
                                            stroke-linecap="round"/>
                                    <defs>
                                        <linearGradient id="gradient" x1="0%" y1="0%" x2="100%" y2="0%">
                                            <stop offset="0%" stop-color="#3b82f6"/>
                                            <stop offset="100%" stop-color="#8b5cf6"/>
                                        </linearGradient>
                                    </defs>
                                </svg>
                                
                                {{-- Score text --}}
                                <div class="absolute inset-0 flex flex-col items-center justify-center">
                                    <span class="text-5xl font-bold text-foreground">{{ number_format($testAttempt->score, 1) }}%</span>
                                    <span class="text-lg text-muted-foreground">Score</span>
                                </div>
                            </div>
                            
                            {{-- Pass/Fail status --}}
                            @php
                                $isPassed = $testAttempt->score >= $testAttempt->test->passing_score;
                            @endphp
                            <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full {{ $isPassed ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }} font-medium">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    @if($isPassed)
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                    @else
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                    @endif
                                </svg>
                                {{ $isPassed ? 'Passed' : 'Failed' }} (Passing: {{ $testAttempt->test->passing_score }}%)
                            </div>
                        </div>

                        {{-- Stats Grid --}}
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                            {{-- Marks --}}
                            <div class="text-center p-6 rounded-lg border border-border bg-background">
                                <div class="text-3xl font-bold text-foreground mb-2">
                                    {{ $correctAnswers * ($testAttempt->test->questions->avg('marks') ?? 1) }}/{{ $testAttempt->test->questions->sum('marks') }}
                                </div>
                                <div class="text-sm text-muted-foreground">Marks</div>
                            </div>
                            
                            {{-- Correct Answers --}}
                            <div class="text-center p-6 rounded-lg border border-border bg-background">
                                <div class="text-3xl font-bold text-green-600 mb-2">{{ $correctAnswers }}</div>
                                <div class="text-sm text-muted-foreground">Correct Answers</div>
                            </div>
                            
                            {{-- Incorrect Answers --}}
                            <div class="text-center p-6 rounded-lg border border-border bg-background">
                                <div class="text-3xl font-bold text-red-600 mb-2">{{ $incorrectAnswers }}</div>
                                <div class="text-sm text-muted-foreground">Incorrect Answers</div>
                            </div>
                        </div>

                        {{-- Time Taken - FIXED --}}
                        <div class="flex items-center justify-center gap-3 p-4 rounded-lg bg-accent/50">
                            <svg class="w-6 h-6 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            <div>
                                <div class="text-sm text-muted-foreground">Time Taken</div>
                                @php
                                    $hours = floor($timeTaken / 60);
                                    $minutes = $timeTaken % 60;
                                    
                                    if ($hours > 0) {
                                        $timeDisplay = $hours . 'h ' . $minutes . 'm';
                                    } else {
                                        $timeDisplay = $minutes . ' minute' . ($minutes != 1 ? 's' : '');
                                    }
                                @endphp
                                <div class="text-lg font-semibold text-foreground">{{ $timeDisplay }}</div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Answers Review --}}
                <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mb-8">
                    {{-- Correct Answers --}}
                    <div class="rounded-lg border border-green-200 bg-green-50 p-6">
                        <h3 class="text-lg font-semibold text-green-800 mb-4 flex items-center gap-2">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            Correct Answers ({{ $correctAnswers }})
                        </h3>
                        <div class="space-y-3">
                            @foreach($answers->where('is_correct', true) as $answer)
                                <div class="p-3 bg-white rounded-lg border border-green-100">
                                    <p class="text-sm text-foreground mb-1">{{ $answer->question->question_text }}</p>
                                    <div class="flex items-center gap-2">
                                        <span class="inline-flex items-center justify-center w-6 h-6 rounded-full bg-green-100 text-green-700 text-xs font-medium">
                                            {{ strtoupper($answer->selected_option) }}
                                        </span>
                                        <span class="text-sm text-green-700 font-medium">{{ $answer->question->{'option_' . strtoupper($answer->selected_option)} }}</span>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    {{-- Incorrect Answers --}}
                    <div class="rounded-lg border border-red-200 bg-red-50 p-6">
                        <h3 class="text-lg font-semibold text-red-800 mb-4 flex items-center gap-2">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                            </svg>
                            Incorrect Answers ({{ $incorrectAnswers }})
                        </h3>
                        <div class="space-y-3">
                            @foreach($answers->where('is_correct', false) as $answer)
                                <div class="p-3 bg-white rounded-lg border border-red-100">
                                    <p class="text-sm text-foreground mb-1">{{ $answer->question->question_text }}</p>
                                    <div class="space-y-2">
                                        <div class="flex items-center gap-2">
                                            <span class="inline-flex items-center justify-center w-6 h-6 rounded-full bg-red-100 text-red-700 text-xs font-medium">
                                                {{ strtoupper($answer->selected_option) }}
                                            </span>
                                            <span class="text-sm text-red-700 font-medium">Your answer: {{ $answer->question->{'option_' . strtoupper($answer->selected_option)} }}</span>
                                        </div>
                                        <div class="flex items-center gap-2">
                                            <span class="inline-flex items-center justify-center w-6 h-6 rounded-full bg-green-100 text-green-700 text-xs font-medium">
                                                {{ strtoupper($answer->question->correct_option) }}
                                            </span>
                                            <span class="text-sm text-green-700 font-medium">Correct: {{ $answer->question->{'option_' . strtoupper($answer->question->correct_option)} }}</span>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>

                {{-- Action Buttons --}}
                <div class="flex flex-col sm:flex-row gap-4 justify-center">
                    <a href="{{ route('candidate-dashboard') }}" 
                       class="inline-flex items-center justify-center gap-2 whitespace-nowrap rounded-lg text-base font-medium ring-offset-background transition-all duration-200 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 border border-border bg-background hover:bg-accent h-12 px-8">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                        </svg>
                        Back to Dashboard
                    </a>
                    
                    <a href="{{ route('candidate.jobs') }}" 
                       class="inline-flex items-center justify-center gap-2 whitespace-nowrap rounded-lg text-base font-medium ring-offset-background transition-all duration-200 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 bg-gradient-primary text-white shadow-md hover:shadow-elevated hover:scale-[1.02] h-12 px-8 btn-glow">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z"/>
                        </svg>
                        View Other Assessments
                    </a>
                </div>
            </div>
        </main>
    </div>
</x-layouts.candidate_dashboard>