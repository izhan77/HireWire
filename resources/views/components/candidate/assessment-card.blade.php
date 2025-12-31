@props(['application'])

@php
$statusConfig = [
    'pending' => [
        'badge' => 'bg-accent text-primary',
        'icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>',
        'text' => 'Start Test',
        'button' => 'hero',
        'action' => route('candidate.test.start', $application->id)
    ],
    'in_progress' => [
        'badge' => 'bg-secondary/20 text-secondary',
        'icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>',
        'text' => 'Continue',
        'button' => 'secondary',
        'action' => route('candidate.test.continue', $application->testAttempt->id)
    ],
    'completed' => [
        'badge' => 'bg-muted text-muted-foreground',
        'icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>',
        'text' => 'Completed',
        'button' => 'outline',
        'action' => route('candidate.result', $application->testAttempt->id)
    ]
];

$config = $statusConfig[$application->status] ?? $statusConfig['pending'];
@endphp

<div class="flex items-center justify-between p-4 rounded-lg border border-border bg-background hover:shadow-sm transition-shadow duration-200">
    <div class="flex-1">
        <div class="flex items-center gap-3 mb-1">
            <h3 class="font-medium text-foreground">{{ $application->job->title }}</h3>
            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium border border-border {{ $config['badge'] }}">
                <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    {!! $config['icon'] !!}
                </svg>
                {{ $config['text'] }}
            </span>
        </div>
        <p class="text-sm text-muted-foreground">{{ $application->job->description ?? 'Assessment for ' . $application->job->title }}</p>
        <div class="flex items-center gap-4 mt-2 text-xs text-muted-foreground">
            <span class="flex items-center gap-1">
                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                {{ $application->job->test->duration_minutes }} minutes
            </span>
            <span>{{ $application->job->test->questions->count() }} questions</span>
            @if($application->status === 'completed' && $application->testAttempt)
                <span class="text-primary font-medium">
                    Score: {{ number_format(($application->testAttempt->score / $application->job->test->total_marks) * 100, 0) }}%
                </span>
            @endif
        </div>
    </div>
    <div class="ml-4">
        @if($application->status === 'pending')
            <a href="{{ $config['action'] }}" class="inline-flex items-center justify-center gap-2 whitespace-nowrap rounded-lg text-base font-medium ring-offset-background transition-all duration-200 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:pointer-events-none disabled:opacity-50 bg-gradient-primary text-white shadow-md hover:shadow-elevated hover:scale-[1.02] h-9 px-4 text-sm btn-glow">
                Start Test
            </a>
        @elseif($application->status === 'in_progress')
            <a href="{{ $config['action'] }}" class="inline-flex items-center justify-center gap-2 whitespace-nowrap rounded-md text-sm font-medium ring-offset-background transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:pointer-events-none disabled:opacity-50 bg-secondary text-secondary-foreground hover:bg-secondary/80 h-9 px-4">
                Continue
            </a>
        @else
            <a href="{{ $config['action'] }}" class="inline-flex items-center justify-center gap-2 whitespace-nowrap rounded-md text-sm font-medium ring-offset-background transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:pointer-events-none disabled:opacity-50 border border-input bg-background hover:bg-accent hover:text-accent-foreground h-9 px-4">
                View Result
            </a>
        @endif
    </div>
</div>