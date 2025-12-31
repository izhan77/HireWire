<x-layouts.auth title="Candidate Register - HireWire">
    <div class="min-h-screen bg-gradient-hero flex items-center justify-center p-4">
        <div class="w-full max-w-md">
            {{-- Logo --}}
            <x-auth.auth-logo delay="0.1s" />

            {{-- Register Card --}}
            <x-auth.auth-card 
                title="Candidate Registration" 
                description="Create your account to take assessments"
                style="animation-delay: 0.2s"
            >
                <form action="{{ route('candidate-register-submit') }}" method="POST" class="space-y-4">
                    @csrf

                    {{-- First Name Field --}}
                    <div class="space-y-2 opacity-0 animate-fade-in-up" style="animation-delay: 0.3s">
                        <label for="first_name" class="text-sm font-medium leading-none text-foreground peer-disabled:cursor-not-allowed peer-disabled:opacity-70">
                            First Name
                        </label>
                        <div class="relative group">
                            <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-5 h-5 text-muted-foreground transition-colors duration-200 group-focus-within:text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                            </svg>
                            <input
                                type="text"
                                id="first_name"
                                name="first_name"
                                placeholder="John"
                                value="{{ old('first_name') }}"
                                required
                                class="flex h-12 w-full rounded-md border border-input bg-background pl-10 px-3 py-2 text-base ring-offset-background file:border-0 file:bg-transparent file:text-sm file:font-medium file:text-foreground placeholder:text-muted-foreground focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary/20 focus-visible:ring-offset-2 disabled:cursor-not-allowed disabled:opacity-50 md:text-sm transition-all duration-200"
                            >
                        </div>
                        @error('first_name')
                            <p class="text-sm text-red-500">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Last Name Field --}}
                    <div class="space-y-2 opacity-0 animate-fade-in-up" style="animation-delay: 0.32s">
                        <label for="last_name" class="text-sm font-medium leading-none text-foreground peer-disabled:cursor-not-allowed peer-disabled:opacity-70">
                            Last Name
                        </label>
                        <div class="relative group">
                            <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-5 h-5 text-muted-foreground transition-colors duration-200 group-focus-within:text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                            </svg>
                            <input
                                type="text"
                                id="last_name"
                                name="last_name"
                                placeholder="Doe"
                                value="{{ old('last_name') }}"
                                required
                                class="flex h-12 w-full rounded-md border border-input bg-background pl-10 px-3 py-2 text-base ring-offset-background file:border-0 file:bg-transparent file:text-sm file:font-medium file:text-foreground placeholder:text-muted-foreground focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary/20 focus-visible:ring-offset-2 disabled:cursor-not-allowed disabled:opacity-50 md:text-sm transition-all duration-200"
                            >
                        </div>
                        @error('last_name')
                            <p class="text-sm text-red-500">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Phone Number Field --}}
                    <div class="space-y-2 opacity-0 animate-fade-in-up" style="animation-delay: 0.35s">
                        <label for="phone_number" class="text-sm font-medium leading-none text-foreground peer-disabled:cursor-not-allowed peer-disabled:opacity-70">
                            Phone Number
                        </label>
                        <div class="relative group">
                            <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-5 h-5 text-muted-foreground transition-colors duration-200 group-focus-within:text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                            </svg>
                            <input
                                type="tel"
                                id="phone_number"
                                name="phone_number"
                                placeholder="+1 (555) 000-0000"
                                value="{{ old('phone_number') }}"
                                required
                                class="flex h-12 w-full rounded-md border border-input bg-background pl-10 px-3 py-2 text-base ring-offset-background file:border-0 file:bg-transparent file:text-sm file:font-medium file:text-foreground placeholder:text-muted-foreground focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary/20 focus-visible:ring-offset-2 disabled:cursor-not-allowed disabled:opacity-50 md:text-sm transition-all duration-200"
                            >
                        </div>
                        @error('phone_number')
                            <p class="text-sm text-red-500">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Email Field --}}
                    <div class="space-y-2 opacity-0 animate-fade-in-up" style="animation-delay: 0.4s">
                        <label for="email" class="text-sm font-medium leading-none text-foreground peer-disabled:cursor-not-allowed peer-disabled:opacity-70">
                            Email
                        </label>
                        <div class="relative group">
                            <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-5 h-5 text-muted-foreground transition-colors duration-200 group-focus-within:text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                            </svg>
                            <input
                                type="email"
                                id="email"
                                name="email"
                                placeholder="candidate@email.com"
                                value="{{ old('email') }}"
                                required
                                class="flex h-12 w-full rounded-md border border-input bg-background pl-10 px-3 py-2 text-base ring-offset-background file:border-0 file:bg-transparent file:text-sm file:font-medium file:text-foreground placeholder:text-muted-foreground focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary/20 focus-visible:ring-offset-2 disabled:cursor-not-allowed disabled:opacity-50 md:text-sm transition-all duration-200"
                            >
                        </div>
                        @error('email')
                            <p class="text-sm text-red-500">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Password Field --}}
                    <div class="space-y-2 opacity-0 animate-fade-in-up" style="animation-delay: 0.45s">
                        <label for="password" class="text-sm font-medium leading-none text-foreground peer-disabled:cursor-not-allowed peer-disabled:opacity-70">
                            Password
                        </label>
                        <div class="relative group">
                            <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-5 h-5 text-muted-foreground transition-colors duration-200 group-focus-within:text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                            </svg>
                            <input
                                type="password"
                                id="password"
                                name="password"
                                placeholder="••••••••"
                                required
                                class="flex h-12 w-full rounded-md border border-input bg-background pl-10 px-3 py-2 text-base ring-offset-background file:border-0 file:bg-transparent file:text-sm file:font-medium file:text-foreground placeholder:text-muted-foreground focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary/20 focus-visible:ring-offset-2 disabled:cursor-not-allowed disabled:opacity-50 md:text-sm transition-all duration-200"
                            >
                        </div>
                        @error('password')
                            <p class="text-sm text-red-500">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Submit Button --}}
                    <div class="opacity-0 animate-fade-in-up" style="animation-delay: 0.5s">
                        <button type="submit" class="inline-flex items-center justify-center gap-2 whitespace-nowrap rounded-lg text-base font-medium ring-offset-background transition-all duration-200 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:pointer-events-none disabled:opacity-50 bg-gradient-primary text-white shadow-md hover:shadow-elevated hover:scale-[1.02] h-12 px-10 w-full btn-glow">
                            Create Account
                        </button>
                    </div>
                </form>

                {{-- Login Link --}}
                <div class="mt-6 text-center opacity-0 animate-fade-in" style="animation-delay: 0.6s">
                    <p class="text-sm text-muted-foreground">
                        Already have an account? 
                        <a href="{{ route('candidate-login') }}" class="text-primary font-medium link-underline">
                            Sign In
                        </a>
                    </p>
                </div>
            </x-auth.auth-card>
        </div>
    </div>
</x-layouts.auth>