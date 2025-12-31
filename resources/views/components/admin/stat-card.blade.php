@props(['title', 'value', 'description', 'icon', 'delay' => '0s'])

@php
    $iconSvgs = [
        'briefcase' =>
            '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>',
        'users' =>
            '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>',
        'clipboard' =>
            '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"/>',
        'trending' =>
            '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/>',
    ];
@endphp

<div class="rounded-lg border bg-card text-card-foreground shadow-card border-border card-hover group opacity-0 animate-fade-in-up"
    style="animation-delay: {{ $delay }}">
    <div class="p-6">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm font-medium text-muted-foreground">{{ $title }}</p>
                <p class="text-3xl font-bold text-foreground mt-1">{{ $value }}</p>
                <p class="text-xs text-muted-foreground mt-1">{{ $description }}</p>
            </div>
            <div
                class="w-12 h-12 rounded-lg bg-accent flex items-center justify-center transition-all duration-300 group-hover:bg-primary group-hover:scale-110">
                <svg class="w-6 h-6 text-accent-foreground transition-colors duration-300 group-hover:text-white"
                    fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    {!! $iconSvgs[$icon] ?? $iconSvgs['clipboard'] !!}
                </svg>
            </div>
        </div>
    </div>
</div>
