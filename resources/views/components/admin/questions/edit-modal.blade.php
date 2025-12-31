@props(['jobs'])

<div id="editQuestionModal" class="hidden fixed inset-0 bg-black/50 backdrop-blur-sm z-50 flex items-center justify-center p-4">
    <div class="bg-card rounded-lg shadow-elevated max-w-md w-full animate-scale-in max-h-[90vh] overflow-y-auto">
        {{-- Modal Header --}}
        <div class="flex items-center justify-between p-6 border-b border-border sticky top-0 bg-card z-10">
            <div>
                <h3 class="text-xl font-semibold text-foreground">Edit Question</h3>
                <p class="text-sm text-muted-foreground mt-1">Update the question details below</p>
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
        <form id="editQuestionForm" action="#" method="POST" class="p-6 space-y-4">
            @csrf
            @method('PUT')
            <input type="hidden" id="editQuestionId" name="question_id">
            
            {{-- Job Position --}}
            <div class="space-y-2">
                <label for="edit_job_id" class="text-sm font-medium text-foreground">Job Position</label>
                <select 
                    id="edit_job_id" 
                    name="job_id"
                    class="flex h-12 w-full rounded-md border border-input bg-background px-3 py-2 text-sm ring-offset-background text-foreground focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary focus-visible:ring-offset-2"
                    required
                >
                    @foreach($jobs as $job)
                        <option value="{{ $job->id }}">{{ $job->title }}</option>
                    @endforeach
                </select>
            </div>

            {{-- Question Text --}}
            <div class="space-y-2">
                <label for="edit_question_text" class="text-sm font-medium text-foreground">Question Text</label>
                <input 
                    type="text" 
                    id="edit_question_text" 
                    name="question_text"
                    placeholder="Enter your question"
                    class="flex h-12 w-full rounded-md border border-input bg-background px-3 py-2 text-sm ring-offset-background placeholder:text-muted-foreground focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary focus-visible:ring-offset-2"
                    required
                >
            </div>

            {{-- Options --}}
            <div class="space-y-2">
                <label class="text-sm font-medium text-foreground">Options</label>
                <input 
                    type="text" 
                    id="edit_option_a"
                    name="option_a"
                    placeholder="Option A"
                    class="flex h-12 w-full rounded-md border border-input bg-background px-3 py-2 text-sm ring-offset-background placeholder:text-muted-foreground focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary focus-visible:ring-offset-2"
                    required
                >
                <input 
                    type="text" 
                    id="edit_option_b"
                    name="option_b"
                    placeholder="Option B"
                    class="flex h-12 w-full rounded-md border border-input bg-background px-3 py-2 text-sm ring-offset-background placeholder:text-muted-foreground focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary focus-visible:ring-offset-2"
                    required
                >
                <input 
                    type="text" 
                    id="edit_option_c"
                    name="option_c"
                    placeholder="Option C"
                    class="flex h-12 w-full rounded-md border border-input bg-background px-3 py-2 text-sm ring-offset-background placeholder:text-muted-foreground focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary focus-visible:ring-offset-2"
                    required
                >
                <input 
                    type="text" 
                    id="edit_option_d"
                    name="option_d"
                    placeholder="Option D"
                    class="flex h-12 w-full rounded-md border border-input bg-background px-3 py-2 text-sm ring-offset-background placeholder:text-muted-foreground focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary focus-visible:ring-offset-2"
                    required
                >
            </div>

            {{-- Marks --}}
            <div class="space-y-2">
                <label for="edit_marks" class="text-sm font-medium text-foreground">Marks</label>
                <input 
                    type="number" 
                    id="edit_marks" 
                    name="marks"
                    min="1"
                    placeholder="1"
                    class="flex h-12 w-full rounded-md border border-input bg-background px-3 py-2 text-sm ring-offset-background placeholder:text-muted-foreground focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary focus-visible:ring-offset-2"
                    required
                >
            </div>

            {{-- Correct Answer --}}
            <div class="space-y-2">
                <label class="text-sm font-medium text-foreground">Correct Answer</label>
                <div class="space-y-2">
                    <div class="flex items-center space-x-2">
                        <input 
                            type="radio" 
                            name="correct_option" {{-- FIXED: Changed from correct_answer to correct_option --}}
                            value="a" 
                            id="edit_answer_a" 
                            class="w-4 h-4 text-primary border-gray-300 focus:ring-primary accent-primary"
                        >
                        <label for="edit_answer_a" class="text-sm text-foreground">Option A</label>
                    </div>
                    <div class="flex items-center space-x-2">
                        <input 
                            type="radio" 
                            name="correct_option" {{-- FIXED: Changed from correct_answer to correct_option --}}
                            value="b" 
                            id="edit_answer_b" 
                            class="w-4 h-4 text-primary border-gray-300 focus:ring-primary accent-primary"
                        >
                        <label for="edit_answer_b" class="text-sm text-foreground">Option B</label>
                    </div>
                    <div class="flex items-center space-x-2">
                        <input 
                            type="radio" 
                            name="correct_option" {{-- FIXED: Changed from correct_answer to correct_option --}}
                            value="c" 
                            id="edit_answer_c" 
                            class="w-4 h-4 text-primary border-gray-300 focus:ring-primary accent-primary"
                        >
                        <label for="edit_answer_c" class="text-sm text-foreground">Option C</label>
                    </div>
                    <div class="flex items-center space-x-2">
                        <input 
                            type="radio" 
                            name="correct_option" {{-- FIXED: Changed from correct_answer to correct_option --}}
                            value="d" 
                            id="edit_answer_d" 
                            class="w-4 h-4 text-primary border-gray-300 focus:ring-primary accent-primary"
                        >
                        <label for="edit_answer_d" class="text-sm text-foreground">Option D</label>
                    </div>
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
                    Update Question
                </button>
            </div>
        </form>
    </div>
</div>