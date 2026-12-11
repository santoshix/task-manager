@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')

<div class="d-flex flex-wrap justify-content-between align-items-center mb-4">
    <div>
        <h2 class="font-weight-bold">My Tasks</h2>
        <p class="text-muted">
            Organize, track and manage your daily tasks.
        </p>
    </div>

    <a href="{{ route('tasks.create') }}" class="btn btn-primary">
        + New Task
    </a>
</div>

<div class="row mb-4">
    <div class="col-md-4 mb-3">
        <div class="card p-4">
            <p class="text-muted">Total Tasks</p>
            <h2>{{ $total }}</h2>
        </div>
    </div>

    <div class="col-md-4 mb-3">
        <div class="card p-4">
            <p class="text-muted">Completed</p>
            <h2 class="text-success">{{ $completed }}</h2>
        </div>
    </div>

    <div class="col-md-4 mb-3">
        <div class="card p-4">
            <p class="text-muted">Pending</p>
            <h2 class="text-warning">{{ $pending }}</h2>
        </div>
    </div>
</div>

<div class="card p-4 mb-4">
    <form method="GET" action="{{ route('tasks.index') }}">
        <div class="form-row">

            <div class="col-md-6 mb-2">
                <label for="search">Search tasks</label>
                <input type="search" id="search" name="search"
                    class="form-control"
                    placeholder="Search by task title..."
                    value="{{ $search }}">
            </div>

            <div class="col-md-3 mb-2">
                <label for="filter-status">Status</label>
                <select name="status" id="filter-status" class="form-control">
                    <option value="">All Statuses</option>
                    <option value="pending"
                        {{ $status === 'pending' ? 'selected' : '' }}>
                        Pending
                    </option>
                    <option value="completed"
                        {{ $status === 'completed' ? 'selected' : '' }}>
                        Completed
                    </option>
                </select>
            </div>

            <div class="col-md-3 mb-2 d-flex align-items-end">
                <button class="btn btn-primary mr-2" type="submit">
                    Search
                </button>
                <a href="{{ route('tasks.index') }}"
                   class="btn btn-outline-secondary">
                    Reset
                </a>
            </div>

        </div>
    </form>
</div>

<div class="card p-4">

    <h5 class="font-weight-bold">All Tasks</h5>

    <p class="text-muted small">
        @if($filtered)
            Clear filters to reorder tasks.
        @else
            Drag the handles to reorder tasks on this page.
        @endif
    </p>

    <p id="reorder-message" class="small" role="status"></p>

    <div class="table-responsive">
        <table class="table table-hover">

            <thead class="thead-light">
                <tr>
                    <th>Order</th>
                    <th>Task</th>
                    <th>Created At</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>

            <tbody id="task-list"
                   data-page="{{ $tasks->currentPage() }}">

            @forelse($tasks as $task)

                <tr data-id="{{ $task->id }}">

                    <td>
                        @unless($filtered)
                            <span class="drag-handle"
                                  draggable="true"
                                  title="Drag to reorder"
                                  style="cursor:grab;font-size:22px;color:#64748b;">
                                &#9776;
                            </span>
                        @endunless
                    </td>

                    <td style="min-width:180px;overflow-wrap:anywhere;">
                        <strong class="{{ $task->status === 'completed' ? 'completed-title' : '' }}">
                            {{ $task->title }}
                        </strong>
                        <br>
                        <small class="text-muted">
                            {{ $task->description }}
                        </small>
                    </td>

                    <td>{{ $task->created_at->format('M d, Y') }}</td>

                    <td>
                        <span class="badge badge-{{ $task->status === 'completed' ? 'success' : 'warning' }}">
                            {{ ucfirst($task->status) }}
                        </span>
                    </td>

                    <td>
                        <form method="POST"
                              action="{{ route('tasks.toggleStatus', $task) }}"
                              class="d-inline">
                            @csrf
                            @method('PATCH')

                            <button class="btn btn-sm btn-outline-success mb-1">
                                {{ $task->status === 'completed' ? 'Reopen' : 'Complete' }}
                            </button>
                        </form>

                        <a href="{{ route('tasks.edit', $task) }}"
                           class="btn btn-sm btn-outline-primary mb-1">
                            Edit
                        </a>

                        <button type="button"
                                class="btn btn-sm btn-outline-danger mb-1"
                                data-toggle="modal"
                                data-target="#deleteTask{{ $task->id }}">
                            Delete
                        </button>
                    </td>

                </tr>

            @empty
                <tr>
                    <td colspan="5" class="text-center text-muted py-5">
                        No tasks found.
                    </td>
                </tr>
            @endforelse

            </tbody>
        </table>
    </div>

    @if($tasks->total() > 0)
        <p class="text-muted small">
            Showing {{ $tasks->firstItem() }} to
            {{ $tasks->lastItem() }} of {{ $tasks->total() }} tasks
        </p>
    @endif

    {{ $tasks->links('pagination::bootstrap-4') }}

</div>

@foreach($tasks as $task)

<div class="modal fade" id="deleteTask{{ $task->id }}" tabindex="-1"
     role="dialog" aria-labelledby="deleteTitle{{ $task->id }}">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title" id="deleteTitle{{ $task->id }}">
                    Delete Task
                </h5>

                <button type="button" class="close" data-dismiss="modal"
                        aria-label="Close">
                    &times;
                </button>
            </div>

            <div class="modal-body">
                Are you sure you want to delete
                <strong>{{ $task->title }}</strong>?

                <p class="text-danger mt-2 mb-0">
                    This action cannot be undone.
                </p>
            </div>

            <div class="modal-footer">
                <button class="btn btn-secondary" data-dismiss="modal">
                    Cancel
                </button>

                <form method="POST"
                      action="{{ route('tasks.destroy', $task) }}">
                    @csrf
                    @method('DELETE')

                    <button type="submit" class="btn btn-danger">
                        Delete Task
                    </button>
                </form>
            </div>

        </div>
    </div>
</div>

@endforeach

@endsection

@push('scripts')
<script>
const list = document.getElementById('task-list');
const message = document.getElementById('reorder-message');

let dragged = null;
let original = [];
let dropped = false;
let saving = false;

function restoreOrder() {
    original.forEach(row => list.appendChild(row));
}

list.addEventListener('dragstart', event => {
    if (!event.target.closest('.drag-handle') || saving) {
        event.preventDefault();
        return;
    }

    dragged = event.target.closest('tr');
    original = Array.from(list.querySelectorAll('tr[data-id]'));
    dropped = false;

    event.dataTransfer.effectAllowed = 'move';
    event.dataTransfer.setData('text/plain', dragged.dataset.id);

    dragged.style.opacity = '0.5';
});

list.addEventListener('dragover', event => {
    if (!dragged) return;

    event.preventDefault();

    const target = event.target.closest('tr[data-id]');

    if (!target || target === dragged) return;

    const rect = target.getBoundingClientRect();
    const after = event.clientY > rect.top + rect.height / 2;

    list.insertBefore(dragged, after ? target.nextSibling : target);
});

list.addEventListener('drop', async event => {
    if (!dragged) return;

    event.preventDefault();

    dropped = true;
    saving = true;
    message.textContent = 'Saving task order...';
    message.className = 'small text-muted';

    const ids = Array.from(list.querySelectorAll('tr[data-id]'))
        .map(row => Number(row.dataset.id));

    try {
        const response = await fetch(@json(route('tasks.reorder')), {
            method: 'PATCH',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': document.querySelector(
                    'meta[name="csrf-token"]'
                ).content
            },
            body: JSON.stringify({
                ids: ids,
                page: Number(list.dataset.page)
            })
        });

        if (!response.ok) {
            throw new Error('Unable to save task order.');
        }

        message.className = 'small text-success';
        message.textContent = 'Task order saved successfully!';

    } catch (error) {
        restoreOrder();
        message.className = 'small text-danger';
        message.textContent = 'Unable to save order. Refresh and try again.';
    } finally {
        saving = false;
    }
});

list.addEventListener('dragend', () => {
    if (dragged) dragged.style.opacity = '1';

    if (!dropped) restoreOrder();

    dragged = null;
});
</script>
@endpush