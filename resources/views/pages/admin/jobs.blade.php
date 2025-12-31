<x-layouts.dashboard title="Jobs - HireWire Admin">

    @if (session('success'))
        <x-ui.toast type="success" :message="session('success')" />
    @endif

    {{-- Page Header --}}
    <div class="opacity-0 animate-fade-in-up" style="animation-delay: 0.1s">
        <div class="flex items-center justify-between mb-8">
            <div>
                <h1 class="text-3xl font-bold text-foreground">Jobs</h1>
                <p class="text-muted-foreground mt-1">Manage job positions and their assessments</p>
            </div>
            <button onclick="openCreateModal()"
                class="inline-flex items-center gap-2 px-6 py-3 bg-primary text-white rounded-lg font-medium hover:bg-primary/90 transition-all duration-200 hover:scale-105">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                </svg>
                Create Job
            </button>
        </div>
    </div>

    {{-- Jobs Table Card --}}
    <div class="opacity-0 animate-fade-in-up" style="animation-delay: 0.3s">
        <div class="bg-card rounded-lg border border-border shadow-card">
            <div class="p-6 border-b border-border">
                <h2 class="text-xl font-semibold text-foreground">All Jobs</h2>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-muted/50">
                        <tr>
                            <th class="text-left py-4 px-6 text-sm font-medium text-muted-foreground">Job Title</th>
                            <th class="text-left py-4 px-6 text-sm font-medium text-muted-foreground">Status</th>
                            <th class="text-left py-4 px-6 text-sm font-medium text-muted-foreground">Duration</th>
                            <th class="text-left py-4 px-6 text-sm font-medium text-muted-foreground">Questions</th>
                            <th class="text-left py-4 px-6 text-sm font-medium text-muted-foreground">Total Marks</th>
                            <th class="text-right py-4 px-6 text-sm font-medium text-muted-foreground">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-border">
                        @if ($jobs && $jobs->count() > 0)
                            @foreach ($jobs as $job)
                                <x-admin.jobs.job-row :title="$job->title" :description="$job->description" :status="$job->is_active ? 'active' : 'closed'"
                                    :duration="$job->duration_minutes" :questions="0" :marks="$job->total_marks" :jobId="$job->id" />
                            @endforeach
                        @else
                            <tr>
                                <td colspan="6" class="py-8 px-6 text-center">
                                    <div class="text-muted-foreground">
                                        <svg class="w-12 h-12 mx-auto mb-4 text-gray-400" fill="none"
                                            stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                        </svg>
                                        <p class="text-lg">No jobs found</p>
                                        <p class="text-sm mt-1">Create your first job posting to get started</p>
                                    </div>
                                </td>
                            </tr>
                        @endif
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- Create Job Modal --}}
    <x-admin.jobs.create-modal />

    {{-- Edit Job Modal --}}
    <x-admin.jobs.edit-modal />

    {{-- Delete Confirmation Modal --}}
    <x-admin.jobs.delete-modal />

    @push('scripts')
        <script>
            function openCreateModal() {
                document.getElementById('createJobModal').classList.remove('hidden');
            }

            function closeCreateModal() {
                document.getElementById('createJobModal').classList.add('hidden');
            }

            // Check if there are validation errors on page load
            document.addEventListener('DOMContentLoaded', function() {
                // If there are Laravel validation errors, open the modal
                @if ($errors->any())
                    openCreateModal();
                @endif
            });

            function openEditModal(jobId) {
                document.getElementById('editJobModal').classList.remove('hidden');
                console.log('Editing job:', jobId);
            }

            function closeEditModal() {
                document.getElementById('editJobModal').classList.add('hidden');
            }

            function openDeleteModal(jobId) {
                currentJobId = jobId;
                isDeleteModalOpen = true;

                const form = document.getElementById('deleteJobForm');
                form.action = `/admin/jobs/${jobId}`;

                document.getElementById('deleteJobModal').classList.remove('hidden');
            }
            document.getElementById('deleteJobModal').classList.remove('hidden');

            function closeDeleteModal() {
                document.getElementById('deleteJobModal').classList.add('hidden');
                currentJobId = null;
                isDeleteModalOpen = false;
            }

            // Close modal on outside click
            window.onclick = function(event) {
                const createModal = document.getElementById('createJobModal');
                const editModal = document.getElementById('editJobModal');
                const deleteModal = document.getElementById('deleteJobModal');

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
