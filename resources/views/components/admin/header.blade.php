<header class="h-16 bg-card border-b border-border flex items-center justify-between px-8">
    <div>
        <h2 class="text-lg font-semibold text-foreground">Admin Panel</h2>
    </div>
    <div class="flex items-center gap-4">
        <span class="text-sm text-muted-foreground">Welcome, {{ Auth::user()->first_name }}</span>
    </div>
</header>