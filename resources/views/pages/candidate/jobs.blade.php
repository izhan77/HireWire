<x-layouts.candidate_dashboard title="Available Jobs - HireWire">
    <div class="min-h-screen bg-neutral">
        <main class="container mx-auto px-4 py-8">
            <div class="mb-8">
                <h1 class="text-3xl font-bold text-foreground">Available Jobs</h1>
                <p class="text-muted-foreground mt-1">Browse and apply to available positions</p>
            </div>

            @if($jobs->isEmpty() && $appliedJobs->isEmpty())
                <div class="text-center py-16 rounded-lg border border-border bg-card">
                    <svg class="w-16 h-16 text-muted-foreground mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                    </svg>
                    <p class="text-muted-foreground">No jobs available at the moment</p>
                    <p class="text-sm text-muted-foreground mt-2">Check back later for new opportunities</p>
                </div>
            @else
                @if($jobs->isNotEmpty())
                    <h2 class="text-xl font-semibold text-foreground mb-6">New Opportunities</h2>
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-12">
                        @foreach($jobs as $job)
                            <x-candidate.job-card :job="$job" :applied="false" />
                        @endforeach
                    </div>
                @endif

                @if($appliedJobs->isNotEmpty())
                    <h2 class="text-xl font-semibold text-foreground mb-6">Already Applied</h2>
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                        @foreach($appliedJobs as $job)
                            <x-candidate.job-card :job="$job" :applied="true" />
                        @endforeach
                    </div>
                @endif
            @endif
        </main>
    </div>
</x-layouts.candidate_dashboard>