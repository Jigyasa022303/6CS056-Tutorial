
@props(['task'])

<div class="task-card flex h-full flex-col rounded-lg border border-gray-200 bg-white p-5 shadow-sm hover:shadow-md transition">

    <div class="mb-3">
        <h3 class="text-lg font-semibold text-gray-900">
            {{ $task->title }}
        </h3>
    </div>

    <p class="mb-4 flex-1 text-sm text-gray-600">
        {{ $task->description ?? 'No description provided.' }}
    </p>

    <div class="mb-4 flex items-center justify-between gap-2">

        <span @class([
            'rounded-full px-3 py-1 text-xs font-medium',
            'bg-yellow-100 text-yellow-800' => $task->status === 'pending',
            'bg-blue-100 text-blue-800' => $task->status === 'in_progress',
            'bg-green-100 text-green-800' => $task->status === 'completed',
        ])>
            {{ ucfirst(str_replace('_', ' ', $task->status)) }}
        </span>

        <span class="text-sm text-gray-500">
            {{ $task->due_date?->format('M d, Y') ?? 'Not set' }}
        </span>

    </div>

    <div class="flex flex-wrap gap-2 border-t border-gray-100 pt-4">

        <a href="{{ route('tasks.show', $task) }}"
           class="rounded bg-gray-100 px-3 py-2 text-sm hover:bg-gray-200">
            View
        </a>

        <a href="{{ route('tasks.edit', $task) }}"
           class="rounded bg-blue-600 px-3 py-2 text-sm text-white hover:bg-blue-700">
            Edit
        </a>

        <button type="button"
                data-id="{{ $task->id }}"
                onclick="openDeleteConfirmation(this)"
                class="rounded bg-red-600 px-3 py-2 text-sm text-white hover:bg-red-700">
            Delete
        </button>

    </div>

</div>
