@props(['title', 'description', 'status', 'duration', 'questions', 'marks', 'jobId'])

@php
    $statusClasses = [
        'active' => 'bg-green-100 text-green-700',
        'draft' => 'bg-gray-100 text-gray-700',
        'closed' => 'bg-red-100 text-red-700',
    ];

    $statusLabels = [
        'active' => 'Active',
        'draft' => 'Draft',
        'closed' => 'Closed',
    ];

    $status = in_array($status, ['active', 'draft', 'closed']) ? $status : 'draft';

@endphp

<tr class="table-row-hover">
    <td class="py-4 px-6">
        <div>
            <p class="font-medium text-foreground">{{ $title }}</p>
            <p class="text-sm text-muted-foreground">{{ Str::limit($description, 100) }}</p>
        </div>
    </td>
    <td class="py-4 px-6">
        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium {{ $statusClasses[$status] }}">
            {{ $statusLabels[$status] }}
        </span>
    </td>
    <td class="py-4 px-6">
        <span class="text-foreground">{{ $duration }} min</span>
    </td>
    <td class="py-4 px-6">
        <span class="text-foreground">{{ $questions }}</span>
    </td>
    <td class="py-4 px-6">
        <span class="text-foreground">{{ $marks }}</span>
    </td>
    <td class="py-4 px-6">
        <div class="flex items-center justify-end gap-2">
            {{-- View Button --}}
            <button onclick="alert('View job {{ $jobId }}')"
                class="p-2 text-muted-foreground hover:text-primary transition-colors duration-200" title="View">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                </svg>
            </button>

            {{-- Edit Button --}}
            <a href="{{ route('jobs.edit', $jobId) }}"
                class="p-2 text-muted-foreground hover:text-primary transition-colors duration-200" title="Edit">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                </svg>
            </a>

            {{-- Delete Button --}}
            <button onclick="openDeleteModal({{ $jobId }})"
                class="p-2 text-muted-foreground hover:text-red-600 transition-colors duration-200" title="Delete">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                </svg>
            </button>
        </div>
    </td>
</tr>
