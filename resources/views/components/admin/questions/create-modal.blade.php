@props(['jobs'])

<div id="createQuestionModal" class="hidden fixed inset-0 bg-black/50 backdrop-blur-sm z-50 flex items-center justify-center p-4">
    <div class="bg-card rounded-lg shadow-elevated max-w-md w-full animate-scale-in max-h-[90vh] overflow-y-auto">
        {{-- Modal Header --}}
        <div class="flex items-center justify-between p-6 border-b border-border sticky top-0 bg-card z-10">
            <div>
                <h3 class="text-xl font-semibold text-foreground">Add New Question</h3>
                <p class="text-sm text-muted-foreground mt-1">Create a new MCQ question for assessment</p>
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
        <form action="{{ route('questions-store') }}" method="POST" class="p-6 space-y-4">
            @csrf
            
            {{-- Job Position --}}
            <div class="space-y-2">
                <label for="job_id" class="text-sm font-medium text-foreground">Job Position</label>
                <select 
                    id="job_id" 
                    name="job_id"
                    class="flex h-12 w-full rounded-md border border-input bg-background px-3 py-2 text-sm ring-offset-background text-muted-foreground focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary focus-visible:ring-offset-2"
                    required
                >
                    <option value="">Select job position</option>
                    @foreach($jobs as $job)
                        <option value="{{ $job->id }}" {{ old('job_id') == $job->id ? 'selected' : '' }}>
                            {{ $job->title }}
                        </option>
                    @endforeach
                </select>
                @error('job_id')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Question Text --}}
            <div class="space-y-2">
                <label for="question_text" class="text-sm font-medium text-foreground">Question Text</label>
                <input 
                    type="text" 
                    id="question_text" 
                    name="question_text"
                    value="{{ old('question_text') }}"
                    placeholder="Enter your question"
                    class="flex h-12 w-full rounded-md border border-input bg-background px-3 py-2 text-sm ring-offset-background placeholder:text-muted-foreground focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary focus-visible:ring-offset-2"
                    required
                >
                @error('question_text')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Options --}}
            <div class="space-y-2">
                <label class="text-sm font-medium text-foreground">Options</label>
                <input 
                    type="text" 
                    name="option_a"
                    value="{{ old('option_a') }}"
                    placeholder="Option A"
                    class="flex h-12 w-full rounded-md border border-input bg-background px-3 py-2 text-sm ring-offset-background placeholder:text-muted-foreground focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary focus-visible:ring-offset-2"
                    required
                >
                @error('option_a')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
                
                <input 
                    type="text" 
                    name="option_b"
                    value="{{ old('option_b') }}"
                    placeholder="Option B"
                    class="flex h-12 w-full rounded-md border border-input bg-background px-3 py-2 text-sm ring-offset-background placeholder:text-muted-foreground focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary focus-visible:ring-offset-2"
                    required
                >
                @error('option_b')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
                
                <input 
                    type="text" 
                    name="option_c"
                    value="{{ old('option_c') }}"
                    placeholder="Option C"
                    class="flex h-12 w-full rounded-md border border-input bg-background px-3 py-2 text-sm ring-offset-background placeholder:text-muted-foreground focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary focus-visible:ring-offset-2"
                    required
                >
                @error('option_c')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
                
                <input 
                    type="text" 
                    name="option_d"
                    value="{{ old('option_d') }}"
                    placeholder="Option D"
                    class="flex h-12 w-full rounded-md border border-input bg-background px-3 py-2 text-sm ring-offset-background placeholder:text-muted-foreground focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary focus-visible:ring-offset-2"
                    required
                >
                @error('option_d')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Marks --}}
            <div class="space-y-2">
                <label for="marks" class="text-sm font-medium text-foreground">Marks</label>
                <input 
                    type="number" 
                    id="marks" 
                    name="marks"
                    value="{{ old('marks', 1) }}"
                    min="1"
                    placeholder="1"
                    class="flex h-12 w-full rounded-md border border-input bg-background px-3 py-2 text-sm ring-offset-background placeholder:text-muted-foreground focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary focus-visible:ring-offset-2"
                    required
                >
                @error('marks')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Correct Answer --}}
            <div class="space-y-2">
                <label class="text-sm font-medium text-foreground">Correct Answer</label>
                <div class="space-y-2">
                    <div class="flex items-center space-x-2">
                        <input 
                            type="radio" 
                            name="correct_option" 
                            value="a" 
                            id="answer_a" 
                            class="w-4 h-4 text-primary border-gray-300 focus:ring-primary accent-primary"
                            {{ old('correct_option', 'a') == 'a' ? 'checked' : '' }}
                        >
                        <label for="answer_a" class="text-sm text-foreground">Option A</label>
                    </div>
                    <div class="flex items-center space-x-2">
                        <input 
                            type="radio" 
                            name="correct_option" 
                            value="b" 
                            id="answer_b" 
                            class="w-4 h-4 text-primary border-gray-300 focus:ring-primary accent-primary"
                            {{ old('correct_option') == 'b' ? 'checked' : '' }}
                        >
                        <label for="answer_b" class="text-sm text-foreground">Option B</label>
                    </div>
                    <div class="flex items-center space-x-2">
                        <input 
                            type="radio" 
                            name="correct_option" 
                            value="c" 
                            id="answer_c" 
                            class="w-4 h-4 text-primary border-gray-300 focus:ring-primary accent-primary"
                            {{ old('correct_option') == 'c' ? 'checked' : '' }}
                        >
                        <label for="answer_c" class="text-sm text-foreground">Option C</label>
                    </div>
                    <div class="flex items-center space-x-2">
                        <input 
                            type="radio" 
                            name="correct_option" 
                            value="d" 
                            id="answer_d" 
                            class="w-4 h-4 text-primary border-gray-300 focus:ring-primary accent-primary"
                            {{ old('correct_option') == 'd' ? 'checked' : '' }}
                        >
                        <label for="answer_d" class="text-sm text-foreground">Option D</label>
                    </div>
                </div>
                @error('correct_option')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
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
                    Add Question
                </button>
            </div>
        </form>
    </div>
</div>