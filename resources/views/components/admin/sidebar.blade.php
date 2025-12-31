<aside class="w-64 bg-card border-r border-border flex flex-col">
    {{-- Logo --}}
    <div class="p-6 border-b border-border">
        <a href="{{ route('admin-dashboard') }}" class="flex items-center gap-2 group">
            <div class="w-10 h-10 rounded-lg bg-gradient-primary flex items-center justify-center transition-transform duration-300 group-hover:scale-110">
                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"/>
                </svg>
            </div>
            <span class="text-xl font-semibold text-foreground">HireWire</span>
        </a>
    </div>

    {{-- Navigation --}}
    <nav class="flex-1 p-4 space-y-1">
        <x-admin.nav-item 
            href="{{ route('admin-dashboard') }}" 
            :active="request()->routeIs('admin-dashboard')"
            icon="dashboard"
        >
            Dashboard
        </x-admin.nav-item>

        <x-admin.nav-item 
            href="{{ route('jobs-list') }}" 
            :active="request()->routeIs('jobs-list')"
            icon="briefcase"
        >
            Jobs
        </x-admin.nav-item>

        <x-admin.nav-item 
            href="{{ route('admin-questions') }}" 
            :active="request()->routeIs('admin-questions')"
            icon="question"
        >
            Questions
        </x-admin.nav-item>

        <x-admin.nav-item 
            href="#" 
            :active="request()->routeIs('admin-candidates*')"
            icon="users"
        >
            Candidates
        </x-admin.nav-item>

        <x-admin.nav-item 
            href="#" 
            :active="request()->routeIs('admin-results*')"
            icon="results"
        >
            Results
        </x-admin.nav-item>
    </nav>

    {{-- Logout Button --}}
    <div class="p-4 border-t border-border">
        <form action="{{ route('admin-logout') }}" method="POST">
            @csrf
            <button type="submit" class="flex items-center gap-3 w-full px-3 py-2 text-sm font-medium text-muted-foreground rounded-lg hover:bg-accent hover:text-primary transition-colors duration-200">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                </svg>
                Logout
            </button>
        </form>
    </div>
</aside>