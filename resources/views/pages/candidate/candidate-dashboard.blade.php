{{-- resources/views/pages/candidate/candidate-dashboard.blade.php --}}
<x-layouts.candidate_dashboard title="Candidate Dashboard - HireWire">
    <div class="min-h-screen bg-neutral">
        {{-- Main Content --}}
        <main class="container mx-auto px-4 py-8">
            <div class="mb-8 opacity-0 animate-fade-in-down" style="animation-delay: 0.1s">
                <h1 class="text-3xl font-bold text-foreground">Your Dashboard</h1>
                <p class="text-muted-foreground mt-1">View available assessments and track your progress</p>
            </div>

            {{-- Stats - Dynamic values --}}
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                <x-candidate.stat-card 
                    icon="play" 
                    count="{{ $availableCount }}" 
                    label="Available Tests"
                    color="accent"
                    delay="0.2s"
                />
                <x-candidate.stat-card 
                    icon="clock" 
                    count="{{ $inProgressCount }}" 
                    label="In Progress"
                    color="secondary"
                    delay="0.3s"
                />
                <x-candidate.stat-card 
                    icon="check" 
                    count="{{ $completedCount }}" 
                    label="Completed"
                    color="accent"
                    delay="0.4s"
                />
            </div>

            {{-- Available Assessments --}}
            <div class="rounded-lg border bg-card text-card-foreground shadow-card border-border opacity-0 animate-scale-in" style="animation-delay: 0.5s">
                <div class="flex flex-col space-y-1.5 p-6">
                    <h3 class="text-xl font-semibold text-foreground">Available Assessments</h3>
                </div>
                <div class="p-6 pt-0">
                    <div class="space-y-4">
                        @forelse($applications->where('status', 'pending') as $application)
                            <x-candidate.application-card :application="$application" />
                        @empty
                            @if($applications->isEmpty())
                                <div class="text-center py-12">
                                    <svg class="w-16 h-16 text-muted-foreground mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                    </svg>
                                    <p class="text-muted-foreground">You haven't applied to any jobs yet</p>
                                    <a href="{{ route('candidate.jobs') }}" class="inline-block mt-4 px-4 py-2 bg-gradient-primary text-white rounded-lg hover:shadow-elevated transition-shadow">
                                        Browse Available Jobs
                                    </a>
                                </div>
                            @else
                                <div class="text-center py-12">
                                    <svg class="w-16 h-16 text-muted-foreground mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                    </svg>
                                    <p class="text-muted-foreground">All assessments completed!</p>
                                    <p class="text-sm text-muted-foreground mt-2">Check your completed tests below</p>
                                </div>
                            @endif
                        @endforelse
                    </div>
                </div>
            </div>

            {{-- In Progress Assessments --}}
            @if($inProgressCount > 0)
            <div class="mt-8 rounded-lg border bg-card text-card-foreground shadow-card border-border opacity-0 animate-scale-in" style="animation-delay: 0.6s">
                <div class="flex flex-col space-y-1.5 p-6">
                    <h3 class="text-xl font-semibold text-foreground">In Progress</h3>
                </div>
                <div class="p-6 pt-0">
                    <div class="space-y-4">
                        @foreach($applications->filter(function($app) {
                            return $app->testAttempt && $app->testAttempt->status === 'in_progress';
                        }) as $application)
                            <x-candidate.application-card :application="$application" />
                        @endforeach
                    </div>
                </div>
            </div>
            @endif

            {{-- Completed Assessments --}}
            @if($completedCount > 0)
            <div class="mt-8 rounded-lg border bg-card text-card-foreground shadow-card border-border opacity-0 animate-scale-in" style="animation-delay: 0.7s">
                <div class="flex flex-col space-y-1.5 p-6">
                    <h3 class="text-xl font-semibold text-foreground">Completed</h3>
                </div>
                <div class="p-6 pt-0">
                    <div class="space-y-4">
                        @foreach($applications->filter(function($app) {
                            return $app->testAttempt && $app->testAttempt->status === 'completed';
                        }) as $application)
                            <x-candidate.application-card :application="$application" />
                        @endforeach
                    </div>
                </div>
            </div>
            @endif
        </main>
    </div>
</x-layouts.candidate_dashboard>