<section class="relative overflow-hidden">
    <div class="absolute inset-0 bg-gradient-hero"></div>
    <div class="absolute inset-0 bg-[radial-gradient(ellipse_at_top_right,_hsl(var(--accent))_0%,_transparent_50%)]"></div>
    <div class="container mx-auto px-4 py-32 md:py-48 relative">
        <div class="max-w-3xl mx-auto text-center">
            <h1 class="text-4xl md:text-5xl lg:text-6xl font-bold text-foreground mb-6 leading-tight opacity-0 animate-fade-in-up" style="animation-delay: 0.1s">
                Hire Smarter with <span class="text-primary">Skill-Based</span> Talent Evaluation
            </h1>
            <p class="text-lg md:text-xl text-muted-foreground mb-10 max-w-2xl mx-auto opacity-0 animate-fade-in-up" style="animation-delay: 0.2s">
                Transform your recruitment process with data-driven assessments. 
                Identify top talent faster with job-specific tests and instant results.
            </p>
            <div class="flex flex-col sm:flex-row gap-4 justify-center opacity-0 animate-fade-in-up" style="animation-delay: 0.3s">

                {{-- Admin Auth Login Link --}}
                <a href="{{ route('admin-login') }}" class="px-10 py-4 bg-gradient-primary text-white rounded-lg text-lg font-medium btn-glow transition-transform duration-300 hover:scale-105">
                    Admin Login
                </a>

                {{-- Candidate Auth Login Link --}}
                <a href="{{ route('candidate-login') }}" class="px-10 py-4 border-2 border-primary text-primary bg-background rounded-lg text-lg font-medium transition-all duration-300 hover:scale-105 hover:bg-accent">
                    Candidate Login
                </a>
            </div>
        </div>
    </div>
</section>