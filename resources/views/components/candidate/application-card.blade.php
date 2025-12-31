{{-- resources/views/components/candidate/application-card.blade.php --}}
@props(['application'])

@php
$statusConfig = [
    'pending' => [
        'badge' => 'bg-accent text-primary border-primary',
        'icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>',
        'text' => 'Start Test',
        'buttonClass' => 'bg-gradient-primary text-white shadow-md hover:shadow-elevated hover:scale-[1.02] btn-glow',
        'action' => route('candidate.assessment.start', $application->id)
    ],
    'in_progress' => [
        'badge' => 'bg-yellow-100 text-yellow-700 border-yellow-500',
        'icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>',
        'text' => 'Continue',
        'buttonClass' => 'bg-yellow-500 text-white hover:bg-yellow-600',
        'action' => $application->testAttempt ? route('candidate.assessment.take', $application->testAttempt->id) : route('candidate.assessment.start', $application->id)
    ],
    'completed' => [
        'badge' => 'bg-green-100 text-green-700 border-green-500',
        'icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>',
        'text' => 'Completed',
        'buttonClass' => 'border border-border bg-background hover:bg-accent',
        'action' => $application->testAttempt ? route('candidate.assessment.result', $application->testAttempt->id) : '#'
    ]
];

// Determine status based on test attempt
$status = 'pending';
if ($application->testAttempt) {
    $status = $application->testAttempt->status; // 'in_progress' or 'completed'
}

$config = $statusConfig[$status] ?? $statusConfig['pending'];
@endphp

<div class="flex items-center justify-between p-4 rounded-lg border border-border bg-card hover:shadow-md transition-all duration-200">
    <div class="flex-1">
        <div class="flex items-center gap-3 mb-2">
            <h3 class="font-semibold text-lg text-foreground">{{ $application->job->title }}</h3>
            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium border {{ $config['badge'] }}">
                <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    {!! $config['icon'] !!}
                </svg>
                {{ $config['text'] }}
            </span>
        </div>
        <p class="text-sm text-muted-foreground mb-3">{{ Str::limit($application->job->description, 100) }}</p>
        <div class="flex items-center gap-4 text-xs text-muted-foreground">
            <span class="flex items-center gap-1">
                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                {{ $application->job->duration_minutes }} minutes
            </span>
            <span class="flex items-center gap-1">
                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"/>
                </svg>
                {{ $application->job->test?->questions->count() ?? 0 }} questions
            </span>
            @if($status === 'completed' && $application->testAttempt)
                <span class="flex items-center gap-1 font-semibold {{ $application->testAttempt->score >= ($application->job->test->passing_score ?? 60) ? 'text-green-600' : 'text-red-600' }}">
                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                    </svg>
                    Score: {{ number_format($application->testAttempt->score, 1) }}%
                </span>
            @endif
        </div>
    </div>
    <div class="ml-4">
        @if($status === 'pending')
            <a href="{{ $config['action'] }}" 
               class="inline-flex items-center justify-center gap-2 whitespace-nowrap rounded-lg text-base font-medium ring-offset-background transition-all duration-200 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 {{ $config['buttonClass'] }} h-10 px-6">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z"/>
                </svg>
                Start Test
            </a>
        @elseif($status === 'in_progress')
            <a href="{{ $config['action'] }}" 
               class="inline-flex items-center justify-center gap-2 whitespace-nowrap rounded-lg text-base font-medium ring-offset-background transition-all duration-200 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 {{ $config['buttonClass'] }} h-10 px-6">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z"/>
                </svg>
                Continue
            </a>
        @else
            <a href="{{ $config['action'] }}" 
               class="inline-flex items-center justify-center gap-2 whitespace-nowrap rounded-lg text-base font-medium ring-offset-background transition-all duration-200 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 {{ $config['buttonClass'] }} h-10 px-6">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                </svg>
                View Result
            </a>
        @endif
    </div>
</div>