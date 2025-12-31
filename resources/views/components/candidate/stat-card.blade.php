@props(['icon', 'count', 'label', 'color', 'delay'])

@php
$iconSvg = [
    'play' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>',
    'clock' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>',
    'check' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>'
];

$colorClasses = [
    'accent' => ['bg' => 'bg-accent', 'text' => 'text-primary'],
    'secondary' => ['bg' => 'bg-secondary/20', 'text' => 'text-secondary'],
    'muted' => ['bg' => 'bg-muted', 'text' => 'text-muted-foreground']
];
@endphp

<div class="rounded-lg border bg-card text-card-foreground shadow-card border-border opacity-0 animate-scale-in" style="animation-delay: {{ $delay }}">
    <div class="p-6">
        <div class="flex items-center gap-4">
            <div class="w-12 h-12 rounded-lg {{ $colorClasses[$color]['bg'] }} flex items-center justify-center">
                <svg class="w-6 h-6 {{ $colorClasses[$color]['text'] }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    {!! $iconSvg[$icon] !!}
                </svg>
            </div>
            <div>
                <p class="text-2xl font-bold text-foreground">{{ $count }}</p>
                <p class="text-sm text-muted-foreground">{{ $label }}</p>
            </div>
        </div>
    </div>
</div>