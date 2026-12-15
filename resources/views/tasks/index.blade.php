
<x-layouts.app title="All Tasks">

    <x-page-header
        title="All Tasks"
        description="Manage and track your tasks">

        <a href="{{ route('tasks.create') }}"
            class="btn btn-primary">
            + Create Task
        </a>

    </x-page-header>

    @if(session('success'))
        <x-alert>
            {{ session('success') }}
        </x-alert>
    @endif

    <div class="card">

        <x-searchbar id="search" placeholder="Search tasks..." />

        <div class="table-wrapper">

            <table>

                <thead>
                    <tr>
                        <th>Task</th>
                        <th>Status</th>
                        <th>Due Date</th>
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody id="tasks-table-body">

                    @forelse($tasks as $task)

                        <tr>
                            <td>
                                <strong>{{ $task->title }}</strong>
                            </td>

                            <td>
                                <span class="badge badge-{{ $task->status }}">
                                    {{ ucfirst(str_replace('_', ' ', $task->status)) }}
                                </span>
                            </td>

                            <td>
                                {{ $task->due_date?->format('M d, Y') ?? 'Not set' }}
                            </td>

                            <td>
                                <div class="actions">

                                    <a href="{{ route('tasks.show', $task) }}"
                                        class="btn btn-outline">
                                        View
                                    </a>

                                    <a href="{{ route('tasks.edit', $task) }}"
                                        class="btn btn-secondary">
                                        Edit
                                    </a>

                                    <button type="button"
                                        class="btn btn-danger delete-task-btn"
                                        data-url="{{ route('tasks.destroy', $task) }}"
                                        data-title="{{ $task->title }}">
                                        Delete
                                    </button>

                                </div>
                            </td>
                        </tr>

                    @empty

                        <tr>
                            <td colspan="4">
                                <div class="empty-state">
                                    <h3>No tasks found</h3>
                                    <p>Create your first task to get started.</p>
                                </div>
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        {{-- Pagination controls will appear here --}}
        <div id="pagination-container" class="pagination">
            {{ $tasks->links() }}
        </div>

    </div>

    <x-modal id="deleteModal" title="Confirm Delete">

        <p id="delete-message">
            Are you sure you want to delete this task?
        </p>

        <div class="actions">

            <button type="button"
                class="btn btn-outline modal-close">
                Cancel
            </button>

            <button type="button"
                class="btn btn-danger"
                id="confirm-delete-btn">
                Yes, Delete
            </button>

        </div>

    </x-modal>

    @push("scripts")
        <script src="/js/fetch-demo.js"></script>
        <script src="{{ asset('js/tasks.js') }}"></script>
    @endpush

</x-layouts.app>
