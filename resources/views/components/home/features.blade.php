@php
$features = [
    [
        'icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"/>',
        'title' => 'Skill-Based Assessments',
        'description' => 'Evaluate candidates with targeted tests designed to measure real-world competencies and job readiness.'
    ],
    [
        'icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>',
        'title' => 'Job-Specific Tests',
        'description' => 'Create customized assessments tailored to each role\'s requirements and your company\'s standards.'
    ],
    [
        'icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>',
        'title' => 'Instant Evaluation',
        'description' => 'Get immediate, detailed results with comprehensive scoring and performance breakdowns.'
    ],
    [
        'icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>',
        'title' => 'Candidate Management',
        'description' => 'Track and manage all candidates through a streamlined dashboard with real-time status updates.'
    ],
    [
        'icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>',
        'title' => 'Advanced Analytics',
        'description' => 'Make data-driven hiring decisions with detailed insights and performance metrics.'
    ],
    [
        'icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>',
        'title' => 'Secure & Reliable',
        'description' => 'Enterprise-grade security ensuring candidate data protection and test integrity.'
    ]
];
@endphp

<section class="relative py-20 md:py-28 overflow-hidden">
    {{-- Video Background --}}
    <div class="absolute inset-0 z-0">
        <video 
            autoplay 
            loop 
            muted 
            playsinline 
            class="absolute inset-0 w-full h-full object-cover opacity-20"
        >
            <source src="{{ asset('videos/video1.mp4') }}" type="video/mp4">
        </video>
        {{-- Overlay to ensure text readability --}}
        <div class="absolute inset-0 bg-neutral/90"></div>
    </div>

    {{-- Content --}}
    <div class="container mx-auto px-4 relative z-10">
        <div class="text-center mb-16">
            <h2 class="text-3xl md:text-4xl font-bold text-foreground mb-4">
                Everything You Need for Modern Hiring
            </h2>
            <p class="text-lg text-muted-foreground max-w-2xl mx-auto">
                Our platform provides comprehensive tools to streamline your recruitment assessment workflow.
            </p>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($features as $index => $feature)
                <div class="bg-card/95 backdrop-blur-sm border border-border rounded-lg shadow-card card-hover group opacity-0 animate-fade-in-up p-6" style="animation-delay: {{ ($index + 1) * 0.1 }}s">
                    <div class="w-12 h-12 rounded-lg bg-accent flex items-center justify-center mb-4 transition-all duration-300 group-hover:bg-primary group-hover:scale-110">
                        <svg class="w-6 h-6 text-primary transition-colors duration-300 group-hover:text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            {!! $feature['icon'] !!}
                        </svg>
                    </div>
                    <h3 class="text-xl font-semibold text-foreground mb-2">{{ $feature['title'] }}</h3>
                    <p class="text-muted-foreground">{{ $feature['description'] }}</p>
                </div>
            @endforeach
        </div>
    </div>
</section>