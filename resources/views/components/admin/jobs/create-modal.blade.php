<div id="createJobModal" class="hidden fixed inset-0 bg-black/50 backdrop-blur-sm z-50 flex items-center justify-center p-4">
    <div class="bg-card rounded-lg shadow-elevated max-w-md w-full animate-scale-in">
        {{-- Modal Header --}}
        <div class="flex items-center justify-between p-6 border-b border-border">
            <div>
                <h3 class="text-xl font-semibold text-foreground">Create New Job</h3>
                <p class="text-sm text-muted-foreground mt-1">Fill in the details for the new job position</p>
            </div>
            <button 
                onclick="closeCreateModal()"
                class="text-muted-foreground hover:text-foreground transition-colors duration-200"
            >
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>

        {{-- Modal Body --}}
        <form action="{{ route('job-store') }}" method="POST" class="p-6 space-y-4">
            @csrf
            
            {{-- Job Title --}}
            <div class="space-y-2">
                <label for="job_title" class="text-sm font-medium text-foreground">Job Title</label>
                <input 
                    type="text" 
                    id="job_title" 
                    name="title"
                    value="{{ old('title') }}"
                    placeholder="e.g., Frontend Developer"
                    class="flex h-12 w-full rounded-md border border-input bg-background px-3 py-2 text-sm ring-offset-background placeholder:text-muted-foreground focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary focus-visible:ring-offset-2"
                    required
                >
                {{-- Error for title --}}
                @error('title')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Description --}}
            <div class="space-y-2">
                <label for="description" class="text-sm font-medium text-foreground">Description</label>
                <textarea 
                    id="description" 
                    name="description"
                    rows="3"
                    placeholder="Brief description of skills required"
                    class="flex w-full rounded-md border border-input bg-background px-3 py-2 text-sm ring-offset-background placeholder:text-muted-foreground focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary focus-visible:ring-offset-2"
                    required
                >{{ old('description') }}</textarea>
                {{-- Error for title --}}
                @error('description')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Duration and Total Marks --}}
            <div class="grid grid-cols-2 gap-4">
                <div class="space-y-2">
                    <label for="duration" class="text-sm font-medium text-foreground">Duration (minutes)</label>
                    <input 
                        type="number" 
                        id="duration" 
                        name="duration_minutes"
                        value="{{ old('duration_minutes') }}"
                        placeholder="60"
                        min="1"
                        class="flex h-12 w-full rounded-md border border-input bg-background px-3 py-2 text-sm ring-offset-background placeholder:text-muted-foreground focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary focus-visible:ring-offset-2"
                        required
                    >
                    {{-- Error for duration_minutes --}}
                    @error('duration_minutes')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="space-y-2">
                    <label for="total_marks" class="text-sm font-medium text-foreground">Total Marks</label>
                    <input 
                        type="number" 
                        id="total_marks" 
                        name="total_marks"
                        value="{{ old('total_marks') }}"
                        placeholder="100"
                        min="1"
                        class="flex h-12 w-full rounded-md border border-input bg-background px-3 py-2 text-sm ring-offset-background placeholder:text-muted-foreground focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary focus-visible:ring-offset-2"
                        required
                    >
                    {{-- Error for total_marks --}}
                    @error('total_marks')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            {{-- Action Buttons --}}
            <div class="flex gap-3 pt-4">
                <button 
                    type="button"
                    onclick="closeCreateModal()"
                    class="flex-1 px-4 py-2 border border-border rounded-lg text-foreground hover:bg-accent transition-colors duration-200"
                >
                    Cancel
                </button>
                <button 
                    type="submit"
                    class="flex-1 px-4 py-2 bg-primary text-white rounded-lg hover:bg-primary/90 transition-colors duration-200"
                >
                    Create Job
                </button>
            </div>
        </form>
    </div>
</div>