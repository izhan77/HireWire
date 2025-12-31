<section class="relative py-32 md:py-40 overflow-hidden">
    {{-- Video Background --}}
    <div class="absolute inset-0 z-0">
        <video 
            autoplay 
            loop 
            muted 
            playsinline 
            class="absolute inset-0 w-full h-full object-cover"
        >
            <source src="{{ asset('videos/video2.mp4') }}" type="video/mp4">
        </video>
        {{-- Dark overlay for better text contrast --}}
        <div class="absolute inset-0 bg-gradient-to-b from-dark/70 via-dark/60 to-dark/70"></div>
    </div>

    {{-- Content --}}
    <div class="container mx-auto px-4 relative z-10">
        <div class="max-w-4xl mx-auto text-center">
            <h2 class="text-4xl md:text-5xl lg:text-6xl font-bold text-white mb-6 leading-tight opacity-0 animate-fade-in-up" style="animation-delay: 0.1s">
                Smart Hiring Made <span class="text-secondary">Simple</span>
            </h2>
            <p class="text-xl md:text-2xl text-white/90 mb-10 max-w-3xl mx-auto opacity-0 animate-fade-in-up" style="animation-delay: 0.2s">
                Streamline your recruitment with AI-powered assessments, real-time analytics, and seamless candidate tracking—all in one platform.
            </p>
            <div class="flex flex-col sm:flex-row gap-4 justify-center opacity-0 animate-fade-in-up" style="animation-delay: 0.3s">
                <a href="/register" class="px-10 py-4 bg-gradient-primary text-white rounded-lg text-lg font-medium btn-glow transition-transform duration-300 hover:scale-105 shadow-elevated">
                    Start Free Trial
                </a>
                <a href="#features" class="px-10 py-4 bg-white/10 backdrop-blur-sm border-2 border-white/30 text-white rounded-lg text-lg font-medium transition-all duration-300 hover:scale-105 hover:bg-white/20">
                    Learn More
                </a>
            </div>
            
            {{-- Stats Section --}}
            <div class="grid grid-cols-3 gap-8 mt-16 opacity-0 animate-fade-in-up" style="animation-delay: 0.4s">
                <div class="text-center">
                    <div class="text-4xl md:text-5xl font-bold text-secondary mb-2">10K+</div>
                    <div class="text-white/80 text-sm md:text-base">Assessments</div>
                </div>
                <div class="text-center">
                    <div class="text-4xl md:text-5xl font-bold text-secondary mb-2">500+</div>
                    <div class="text-white/80 text-sm md:text-base">Companies</div>
                </div>
                <div class="text-center">
                    <div class="text-4xl md:text-5xl font-bold text-secondary mb-2">98%</div>
                    <div class="text-white/80 text-sm md:text-base">Satisfaction</div>
                </div>
            </div>
        </div>
    </div>
</section>