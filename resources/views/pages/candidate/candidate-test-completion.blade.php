<x-layouts.app title="Test Result - HireWire">
    <div class="min-h-screen bg-neutral">
        {{-- Header --}}
        <header class="bg-card border-b border-border animate-fade-in-down">
            <div class="container mx-auto flex items-center justify-between h-16 px-4">
                <a href="/" class="flex items-center gap-2 group">
                    <div class="w-8 h-8 rounded-lg bg-gradient-primary flex items-center justify-center transition-transform duration-300 group-hover:scale-110">
                        <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"/>
                        </svg>
                    </div>
                    <span class="text-xl font-semibold text-foreground">HireWire</span>
                </a>
            </div>
        </header>

        {{-- Main Content --}}
        <main class="container mx-auto px-4 py-12 max-w-2xl">
            <div class="rounded-lg border bg-card text-card-foreground shadow-elevated border-border overflow-hidden opacity-0 animate-scale-in" style="animation-delay: 0.1s">
                {{-- Status Banner --}}
                <div class="py-8 px-6 text-center {{ $result['is_passed'] ? 'bg-accent' : 'bg-destructive/10' }}">
                    <div class="w-20 h-20 rounded-full mx-auto mb-4 flex items-center justify-center animate-float {{ $result['is_passed'] ? 'bg-primary' : 'bg-destructive' }}">
                        <svg class="w-10 h-10 text-primary-foreground" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z"/>
                        </svg>
                    </div>
                    <h1 class="text-2xl font-bold text-foreground mb-2">
                        {{ $result['is_passed'] ? 'Congratulations!' : 'Test Completed' }}
                    </h1>
                    <p class="text-muted-foreground">
                        {{ $result['is_passed'] 
                            ? 'You have successfully passed the assessment' 
                            : 'Unfortunately, you did not meet the passing criteria' 
                        }}
                    </p>
                </div>

                <div class="p-8">
                    {{-- Job Title --}}
                    <div class="text-center mb-8 opacity-0 animate-fade-in-up" style="animation-delay: 0.2s">
                        <span class="inline-flex items-center px-4 py-1.5 rounded-full text-sm font-medium bg-muted text-muted-foreground">
                            {{ $result['job_title'] }} Assessment
                        </span>
                    </div>

                    {{-- Score Circle --}}
                    <div class="flex justify-center mb-8 opacity-0 animate-scale-in" style="animation-delay: 0.3s">
                        <div class="relative w-40 h-40">
                            <svg class="w-full h-full transform -rotate-90">
                                <circle cx="80" cy="80" r="70" stroke="currentColor" stroke-width="12" fill="none" class="text-muted"/>
                                <circle 
                                    cx="80" 
                                    cy="80" 
                                    r="70" 
                                    stroke="currentColor" 
                                    stroke-width="12" 
                                    fill="none" 
                                    stroke-dasharray="{{ 2 * pi() * 70 }}"
                                    stroke-dashoffset="{{ 2 * pi() * 70 * (1 - $result['percentage'] / 100) }}"
                                    class="{{ $result['is_passed'] ? 'text-primary' : 'text-destructive' }} transition-all duration-1000 ease-out"
                                    stroke-linecap="round"
                                />
                            </svg>
                            <div class="absolute inset-0 flex flex-col items-center justify-center">
                                <span class="text-4xl font-bold text-foreground">{{ $result['percentage'] }}%</span>
                                <span class="text-sm text-muted-foreground">Score</span>
                            </div>
                        </div>
                    </div>

                    {{-- Stats Grid --}}
                    <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-8">
                        <div class="text-center p-4 rounded-lg bg-muted opacity-0 animate-fade-in-up transition-transform duration-200 hover:scale-105" style="animation-delay: 0.4s">
                            <p class="text-2xl font-bold text-foreground">{{ $result['score'] }}/{{ $result['total_marks'] }}</p>
                            <p class="text-sm text-muted-foreground">Marks</p>
                        </div>
                        <div class="text-center p-4 rounded-lg bg-accent opacity-0 animate-fade-in-up transition-transform duration-200 hover:scale-105" style="animation-delay: 0.5s">
                            <p class="text-2xl font-bold text-primary">{{ $result['correct'] }}</p>
                            <p class="text-sm text-muted-foreground">Correct</p>
                        </div>
                        <div class="text-center p-4 rounded-lg bg-destructive/10 opacity-0 animate-fade-in-up transition-transform duration-200 hover:scale-105" style="animation-delay: 0.6s">
                            <p class="text-2xl font-bold text-destructive">{{ $result['incorrect'] }}</p>
                            <p class="text-sm text-muted-foreground">Incorrect</p>
                        </div>
                        <div class="text-center p-4 rounded-lg bg-muted opacity-0 animate-fade-in-up transition-transform duration-200 hover:scale-105" style="animation-delay: 0.7s">
                            <p class="text-2xl font-bold text-foreground">{{ $result['time_taken'] }}</p>
                            <p class="text-sm text-muted-foreground">Time Taken</p>
                        </div>
                    </div>

                    {{-- Answer Breakdown --}}
                    <div class="space-y-3 mb-8">
                        <div class="flex items-center justify-between p-3 rounded-lg border border-border opacity-0 animate-fade-in-up transition-all duration-200 hover:bg-accent/30" style="animation-delay: 0.8s">
                            <div class="flex items-center gap-3">
                                <svg class="w-5 h-5 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                                <span class="text-foreground">Correct Answers</span>
                            </div>
                            <span class="font-semibold text-primary">{{ $result['correct'] }}</span>
                        </div>
                        <div class="flex items-center justify-between p-3 rounded-lg border border-border opacity-0 animate-fade-in-up transition-all duration-200 hover:bg-destructive/5" style="animation-delay: 0.9s">
                            <div class="flex items-center gap-3">
                                <svg class="w-5 h-5 text-destructive" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                                <span class="text-foreground">Incorrect Answers</span>
                            </div>
                            <span class="font-semibold text-destructive">{{ $result['incorrect'] }}</span>
                        </div>
                    </div>

                    {{-- Action Buttons --}}
                    <div class="flex flex-col sm:flex-row gap-4 justify-center opacity-0 animate-fade-in-up" style="animation-delay: 1s">
                        <a href="{{ route('candidate-dashboard') }}" class="inline-flex items-center justify-center gap-2 whitespace-nowrap rounded-md text-sm font-medium ring-offset-background transition-all duration-200 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:pointer-events-none disabled:opacity-50 border border-input bg-background hover:bg-accent hover:text-accent-foreground h-10 px-4 py-2 hover:scale-105">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                            </svg>
                            Back to Dashboard
                        </a>
                        <a href="{{ route('candidate-dashboard') }}" class="inline-flex items-center justify-center gap-2 whitespace-nowrap rounded-lg text-base font-medium ring-offset-background transition-all duration-200 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:pointer-events-none disabled:opacity-50 bg-gradient-primary text-white shadow-md hover:shadow-elevated hover:scale-[1.02] h-10 px-10 btn-glow">
                            View Other Assessments
                        </a>
                    </div>
                </div>
            </div>
        </main>
    </div>
</x-layouts.app>