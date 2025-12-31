@props(['title', 'description'])

<div {{ $attributes->merge(['class' => 'rounded-lg border bg-card text-card-foreground shadow-elevated border-border opacity-0 animate-scale-in']) }}>
    <div class="flex flex-col space-y-1.5 p-6 text-center pb-4">
        <h3 class="text-2xl font-bold text-foreground">{{ $title }}</h3>
        <p class="text-sm text-muted-foreground">{{ $description }}</p>
    </div>
    <div class="p-6 pt-0">
        {{ $slot }}
    </div>
</div>