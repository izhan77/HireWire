@props(['class' => 'w-5 h-5'])

<div {{ $attributes->merge(['class' => 'inline-block']) }}>
    <div class="w-10 h-10 rounded-lg bg-gradient-primary flex items-center justify-center transition-transform duration-300 group-hover:scale-110">
        <svg class="{{ $class }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                d="M10 19l-7-7m0 0l7-7m-7 7h18" />
        </svg>
    </div>
</div>