<x-layouts.dashboard title="Questions - HireWire">
    <div class="space-y-8">
        {{-- Success Message --}}
        @if (session('success'))
            <x-ui.toast type="success" :message="session('success')" />
        @endif

        {{-- Header --}}
        <div class="flex items-center justify-between opacity-0 animate-fade-in-down" style="animation-delay: 0.1s">
            <div>
                <h1 class="text-3xl font-bold text-foreground">Questions</h1>
                <p class="text-muted-foreground mt-1">Manage MCQ questions for assessments</p>
            </div>
            <button onclick="openCreateModal()"
                class="inline-flex items-center justify-center gap-2 whitespace-nowrap rounded-lg text-base font-medium ring-offset-background transition-all duration-200 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:pointer-events-none disabled:opacity-50 bg-gradient-primary text-white shadow-md hover:shadow-elevated hover:scale-[1.02] h-10 px-6 btn-glow">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                </svg>
                Add Question
            </button>
        </div>

        {{-- Questions Grid --}}
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            @forelse($questions as $index => $question)
                <x-admin.questions.question-card 
                    :id="$question->id" 
                    :job="$question->job_title" 
                    :jobId="$question->job_id" 
                    :question="$question->question_text"
                    :optionA="$question->option_a" 
                    :optionB="$question->option_b" 
                    :optionC="$question->option_c" 
                    :optionD="$question->option_d" 
                    :correctAnswer="$question->correct_option"
                    :marks="$question->marks" 
                    :delay="0.1 * ($index + 1) . 's'" 
                />
            @empty
                <div class="col-span-2 text-center py-12 opacity-0 animate-fade-in-up" style="animation-delay: 0.1s">
                    <svg class="w-16 h-16 text-muted-foreground mx-auto mb-4" fill="none" stroke="currentColor"
                        viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <p class="text-muted-foreground mb-4">No questions created yet</p>
                    <button onclick="openCreateModal()"
                        class="inline-flex items-center justify-center gap-2 whitespace-nowrap rounded-lg text-base font-medium bg-gradient-primary text-white shadow-md hover:shadow-elevated hover:scale-[1.02] h-10 px-6">
                        Create Your First Question
                    </button>
                </div>
            @endforelse
        </div>
    </div>

    {{-- Create Modal --}}
    <x-admin.questions.create-modal :jobs="$activeJobs" />

    {{-- Edit Modal --}}
    <x-admin.questions.edit-modal :jobs="$activeJobs" />

    {{-- Delete Modal --}}
    <x-admin.questions.delete-modal />

    @push('scripts')
        <script>
            function openCreateModal() {
                document.getElementById('createQuestionModal').classList.remove('hidden');
            }

            function closeCreateModal() {
                document.getElementById('createQuestionModal').classList.add('hidden');
            }

            function openEditModal(id, jobId, jobTitle, question, optA, optB, optC, optD, correct, marks) {
                // Set values
                document.getElementById('editQuestionId').value = id;
                document.getElementById('edit_job_id').value = jobId;
                document.getElementById('edit_question_text').value = question;
                document.getElementById('edit_option_a').value = optA;
                document.getElementById('edit_option_b').value = optB;
                document.getElementById('edit_option_c').value = optC;
                document.getElementById('edit_option_d').value = optD;
                document.getElementById('edit_marks').value = marks;

                // Set correct answer radio
                const correctRadio = document.querySelector(`#editQuestionModal input[name="correct_option"][value="${correct}"]`);
                if (correctRadio) {
                    correctRadio.checked = true;
                }

                // Update form action
                document.getElementById('editQuestionForm').action = `/admin/questions/${id}`;

                // Show modal
                document.getElementById('editQuestionModal').classList.remove('hidden');
            }

            function closeEditModal() {
                document.getElementById('editQuestionModal').classList.add('hidden');
            }

            let currentQuestionId = null;

            function openDeleteModal(questionId) {
                currentQuestionId = questionId;
                document.getElementById('deleteQuestionForm').action = `/admin/questions/${questionId}`;
                document.getElementById('deleteQuestionModal').classList.remove('hidden');
            }

            function closeDeleteModal() {
                document.getElementById('deleteQuestionModal').classList.add('hidden');
                currentQuestionId = null;
            }

            // Check if there are validation errors on page load
            document.addEventListener('DOMContentLoaded', function() {
                @if ($errors->any())
                    openCreateModal();
                @endif
            });

            // Close modal on outside click
            window.onclick = function(event) {
                const createModal = document.getElementById('createQuestionModal');
                const editModal = document.getElementById('editQuestionModal');
                const deleteModal = document.getElementById('deleteQuestionModal');

                if (event.target === createModal) {
                    closeCreateModal();
                }
                if (event.target === editModal) {
                    closeEditModal();
                }
                if (event.target === deleteModal) {
                    closeDeleteModal();
                }
            }
        </script>
    @endpush
</x-layouts.dashboard>