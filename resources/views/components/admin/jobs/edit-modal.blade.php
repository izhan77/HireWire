<div id="editJobModal" class="hidden fixed inset-0 bg-black/50 backdrop-blur-sm z-50 flex items-center justify-center p-4">
    <div class="bg-card rounded-lg shadow-elevated max-w-md w-full animate-scale-in">
        {{-- Modal Header --}}
        <div class="flex items-center justify-between p-6 border-b border-border">
            <div>
                <h3 class="text-xl font-semibold text-foreground">Edit Job</h3>
                <p class="text-sm text-muted-foreground mt-1">Update the job details below</p>
            </div>
            <button 
                onclick="closeEditModal()"
                class="text-muted-foreground hover:text-foreground transition-colors duration-200"
            >
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>

        {{-- Modal Body --}}
        <form action="#" method="POST" class="p-6 space-y-4">
            @csrf
            
            {{-- Job Title --}}
            <div class="space-y-2">
                <label for="edit_job_title" class="text-sm font-medium text-foreground">Job Title</label>
                <input 
                    type="text" 
                    id="edit_job_title" 
                    name="title"
                    value="Frontend Developer"
                    class="flex h-12 w-full rounded-md border border-input bg-background px-3 py-2 text-sm ring-offset-background placeholder:text-muted-foreground focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary focus-visible:ring-offset-2"
                    required
                >
            </div>

            {{-- Description --}}
            <div class="space-y-2">
                <label for="edit_description" class="text-sm font-medium text-foreground">Description</label>
                <textarea 
                    id="edit_description" 
                    name="description"
                    rows="3"
                    class="flex w-full rounded-md border border-input bg-background px-3 py-2 text-sm ring-offset-background placeholder:text-muted-foreground focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary focus-visible:ring-offset-2"
                    required
                >React, TypeScript, CSS</textarea>
            </div>

            {{-- Duration and Total Marks --}}
            <div class="grid grid-cols-2 gap-4">
                <div class="space-y-2">
                    <label for="edit_duration" class="text-sm font-medium text-foreground">Duration (minutes)</label>
                    <input 
                        type="number" 
                        id="edit_duration" 
                        name="duration_minutes"
                        value="60"
                        min="1"
                        class="flex h-12 w-full rounded-md border border-input bg-background px-3 py-2 text-sm ring-offset-background placeholder:text-muted-foreground focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary focus-visible:ring-offset-2"
                        required
                    >
                </div>

                <div class="space-y-2">
                    <label for="edit_total_marks" class="text-sm font-medium text-foreground">Total Marks</label>
                    <input 
                        type="number" 
                        id="edit_total_marks" 
                        name="total_marks"
                        value="100"
                        min="1"
                        class="flex h-12 w-full rounded-md border border-input bg-background px-3 py-2 text-sm ring-offset-background placeholder:text-muted-foreground focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary focus-visible:ring-offset-2"
                        required
                    >
                </div>
            </div>

            {{-- Action Buttons --}}
            <div class="flex gap-3 pt-4">
                <button 
                    type="button"
                    onclick="closeEditModal()"
                    class="flex-1 px-4 py-2 border border-border rounded-lg text-foreground hover:bg-accent transition-colors duration-200"
                >
                    Cancel
                </button>
                <button 
                    type="submit"
                    class="flex-1 px-4 py-2 bg-primary text-white rounded-lg hover:bg-primary/90 transition-colors duration-200"
                >
                    Update Job
                </button>
            </div>
        </form>
    </div>
</div>