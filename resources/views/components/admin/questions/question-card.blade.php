@props(['id', 'job', 'jobId', 'question', 'optionA', 'optionB', 'optionC', 'optionD', 'correctAnswer', 'marks', 'delay' => '0s'])

@php
    $optionA = $optionA ?? 'Option A not set';
    $optionB = $optionB ?? 'Option B not set';
    $optionC = $optionC ?? 'Option C not set';
    $optionD = $optionD ?? 'Option D not set';
    $marks = $marks ?? 'N/A';
@endphp

<div class="rounded-lg border bg-card text-card-foreground shadow-card border-border opacity-0 animate-scale-in hover:shadow-elevated transition-shadow duration-200" style="animation-delay: {{ $delay }}">
    <div class="flex flex-col space-y-1.5 p-6 pb-3">
        <div class="flex items-start justify-between">
            <div class="flex-1">
                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-accent text-primary mb-2">
                    {{ $job }}
                </span>
                <h3 class="text-base font-medium text-foreground">{{ $question }}</h3>
                <p class="text-xs text-muted-foreground mt-1">Marks: {{ $marks }}</p>
            </div>
            <div class="flex items-center gap-1 ml-2">
                <button 
                    onclick="openEditModal('{{ $id }}', '{{ $jobId }}', '{{ $job }}', '{{ addslashes($question) }}', '{{ addslashes($optionA) }}', '{{ addslashes($optionB) }}', '{{ addslashes($optionC) }}', '{{ addslashes($optionD) }}', '{{ $correctAnswer }}', '{{ $marks }}')"
                    class="inline-flex items-center justify-center gap-2 whitespace-nowrap rounded-md text-sm font-medium ring-offset-background transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:pointer-events-none disabled:opacity-50 hover:bg-accent hover:text-accent-foreground h-8 w-8"
                >
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                    </svg>
                </button>
                <button 
                    onclick="openDeleteModal({{ $id }})"
                    class="inline-flex items-center justify-center gap-2 whitespace-nowrap rounded-md text-sm font-medium ring-offset-background transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:pointer-events-none disabled:opacity-50 hover:bg-accent hover:text-accent-foreground h-8 w-8 text-destructive"
                >
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                    </svg>
                </button>
            </div>
        </div>
    </div>
    <div class="p-6 pt-0">
        <div class="space-y-2">
            <div class="px-3 py-2 rounded-lg text-sm {{ $correctAnswer === 'a' ? 'bg-accent text-primary font-medium' : 'bg-muted text-muted-foreground' }}">
                A. {{ $optionA }}
            </div>
            <div class="px-3 py-2 rounded-lg text-sm {{ $correctAnswer === 'b' ? 'bg-accent text-primary font-medium' : 'bg-muted text-muted-foreground' }}">
                B. {{ $optionB }}
            </div>
            <div class="px-3 py-2 rounded-lg text-sm {{ $correctAnswer === 'c' ? 'bg-accent text-primary font-medium' : 'bg-muted text-muted-foreground' }}">
                C. {{ $optionC }}
            </div>
            <div class="px-3 py-2 rounded-lg text-sm {{ $correctAnswer === 'd' ? 'bg-accent text-primary font-medium' : 'bg-muted text-muted-foreground' }}">
                D. {{ $optionD }}
            </div>
        </div>
    </div>
</div>