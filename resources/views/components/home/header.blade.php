<header class="border-b border-border bg-background/80 backdrop-blur-sm sticky top-0 z-50 animate-fade-in-down">
    <nav class="container mx-auto flex items-center justify-between h-16 px-4">
        
        {{-- Logo --}}
        <a href=" {{ route('home') }} " class="flex items-center gap-2 group">
            <div class="w-8 h-8 rounded-lg bg-gradient-primary flex items-center justify-center transition-transform duration-300 group-hover:scale-110">
                <x-icons.document class="w-5 h-5 text-white" />
            </div>
            <span class="text-xl font-semibold text-foreground">HireWire</span>
        </a>
        <div class="flex items-center gap-3">
            {{-- Admin Auth Login Link --}}
            <a href="{{ route('admin-login') }}" class="px-4 py-2 rounded-lg text-sm font-medium transition-all duration-300 hover:bg-accent">
                Admin Login
            </a>

            {{-- Candidate Auth Login Link --}}
            <a href="{{ route('candidate-login') }}" class="px-4 py-2 bg-gradient-primary text-white rounded-lg text-sm font-medium btn-glow transition-transform duration-300 hover:scale-105">
                Candidate Login
            </a>
        </div>
    </nav>
</header>