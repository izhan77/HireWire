<div id="deleteQuestionModal" class="hidden fixed inset-0 bg-black/50 backdrop-blur-sm z-50 flex items-center justify-center p-4">
    <div class="bg-card rounded-lg shadow-elevated max-w-md w-full animate-scale-in">
        <div class="p-6">
            <div class="flex items-center gap-4 mb-4">
                <div class="w-12 h-12 rounded-full bg-red-100 flex items-center justify-center">
                    <svg class="w-6 h-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                    </svg>
                </div>
                <div>
                    <h3 class="text-lg font-semibold text-foreground">Delete Question</h3>
                    <p class="text-sm text-muted-foreground">Are you sure you want to delete this question?</p>
                </div>
            </div>
            
            <p class="text-sm text-muted-foreground mb-6">
                This action cannot be undone. The question will be permanently removed from the assessment.
            </p>

            <form id="deleteQuestionForm" method="POST" class="flex gap-3">
                @csrf
                @method('DELETE')
                
                <button 
                    type="button"
                    onclick="closeDeleteModal()"
                    class="flex-1 px-4 py-2 border border-border rounded-lg text-foreground hover:bg-accent transition-colors duration-200"
                >
                    Cancel
                </button>
                <button 
                    type="submit"
                    class="flex-1 px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 transition-colors duration-200"
                >
                    Delete
                </button>
            </form>
        </div>
    </div>
</div>