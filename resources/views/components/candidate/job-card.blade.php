{{-- resources/views/components/candidate/job-card.blade.php --}}
@props(['job', 'applied' => false])

<div class="rounded-lg border bg-card text-card-foreground shadow-card border-border hover:shadow-elevated transition-shadow duration-200">
    <div class="p-6">
        <div class="flex items-start justify-between mb-4">
            <div class="flex-1">
                <h3 class="text-lg font-semibold text-foreground">{{ $job->title }}</h3>
                <p class="text-sm text-muted-foreground mt-1 line-clamp-2">{{ $job->description }}</p>
            </div>
            @if($applied)
                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-accent text-primary ml-2">
                    Applied
                </span>
            @endif
        </div>

        <div class="space-y-3">
            <div class="flex items-center justify-between text-sm">
                <span class="text-muted-foreground">Duration</span>
                <span class="font-medium">{{ $job->duration_minutes }} minutes</span>
            </div>
            <div class="flex items-center justify-between text-sm">
                <span class="text-muted-foreground">Questions</span>
                <span class="font-medium">{{ $job->test?->questions->count() ?? 0 }}</span>
            </div>
            <div class="flex items-center justify-between text-sm">
                <span class="text-muted-foreground">Passing Score</span>
                <span class="font-medium">{{ $job->test?->passing_score ?? 60 }}%</span>
            </div>
        </div>

        <div class="mt-6">
            @if($applied)
                <a href="{{ route('candidate-dashboard') }}" 
                   class="w-full inline-flex items-center justify-center px-4 py-2 border border-border rounded-lg text-foreground hover:bg-accent transition-colors duration-200">
                    View in Dashboard
                </a>
            @else
                <form action="{{ route('candidate.jobs.apply', $job) }}" method="POST">
                    @csrf
                    <button type="submit" 
                            class="w-full inline-flex items-center justify-center gap-2 whitespace-nowrap rounded-lg text-base font-medium ring-offset-background transition-all duration-200 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 bg-gradient-primary text-white shadow-md hover:shadow-elevated hover:scale-[1.02] h-10 px-4 btn-glow">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        Apply Now
                    </button>
                </form>
            @endif
        </div>
    </div>
</div>