@props(['type' => 'success', 'message' => '', 'id' => uniqid()])

@php
    $colors = [
        'success' => 'bg-primary border-primary/80 text-white',
        'error' => 'bg-red-500 border-red-600 text-white', 
        'warning' => 'bg-yellow-500 border-yellow-600 text-white',
        'info' => 'bg-blue-500 border-blue-600 text-white',
    ];
    
    $icons = [
        'success' => 'M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z',
        'error' => 'M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z',
        'warning' => 'M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.998-.833-2.732 0L4.282 16.5c-.77.833.192 2.5 1.732 2.5z',
        'info' => 'M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z',
    ];
@endphp

<div id="toast-{{ $id }}" 
     class="fixed bottom-4 right-4 {{ $colors[$type] }} rounded-lg shadow-elevated border p-4 animate-fade-in-up z-[9999] max-w-sm">
    
    <div class="flex items-center gap-3">
        <svg class="h-5 w-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $icons[$type] }}"/>
        </svg>
        
        <div class="flex-1">
            <p class="text-sm font-medium">{{ $message }}</p>
        </div>
        
        <button onclick="this.parentElement.parentElement.remove()" 
                class="ml-2 text-white/80 hover:text-white transition-colors duration-200">
            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
            </svg>
        </button>
    </div>
</div>

<script>
// Auto remove after 5 seconds
setTimeout(() => {
    const toast = document.getElementById('toast-{{ $id }}');
    if(toast) {
        toast.style.opacity = '0';
        toast.style.transform = 'translateY(20px)';
        toast.style.transition = 'all 0.3s ease-out';
        setTimeout(() => toast.remove(), 300);
    }
}, 3000);
</script>