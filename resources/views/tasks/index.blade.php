{{-- ==================== tasks/index.blade.php ==================== --}}
@extends('layouts.app')

@section('content')
    <!-- Page Header -->
    <div class="page-header">
        <h1><i class="fas fa-tasks me-2"></i>My Tasks</h1>
        <p>Organize your work, boost your productivity</p>
    </div>

    <!-- Stats Section -->
    <div class="stats-row">
        <div class="stat-card pending">
            <div class="stat-number">{{ $tasks->where('status', 'pending')->count() }}</div>
            <div class="stat-label">Pending</div>
        </div>
        <div class="stat-card progress h-100">
            <div class="stat-number">{{ $tasks->where('status', 'in_progress')->count() }}</div>
            <div class="stat-label">In Progress</div>
        </div>
        <div class="stat-card completed">
            <div class="stat-number">{{ $tasks->where('status', 'completed')->count() }}</div>
            <div class="stat-label">Completed</div>
        </div>
    </div>

    <!-- Add Task Form -->
    <div class="add-task-card">
        <form action="{{ route('tasks.store') }}" method="POST">
            @csrf
            <div class="row g-3 align-items-end">
                <div class="col-md-5">
                    <label class="text-white mb-2 fw-medium">Task Title</label>
                    <input type="text" name="title" class="form-control form-control-custom"
                        placeholder="What needs to be done?" required>
                </div>
                <div class="col-md-5">
                    <label class="text-white mb-2 fw-medium">Description</label>
                    <input type="text" name="description" class="form-control form-control-custom"
                        placeholder="Add more details (optional)">
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-add w-100">
                        <i class="fas fa-plus"></i> Add
                    </button>
                </div>
            </div>
        </form>
    </div>

    <!-- Tasks Grid -->
    @if ($tasks->count() > 0)
        <div class="tasks-grid">
            @foreach ($tasks as $task)
                <div class="task-card">
                    <div class="task-header">
                        <h3 class="task-title">{{ $task->title }}</h3>
                        <span class="status-badge {{ $task->status }}">
                            @if ($task->status == 'pending')
                                <i class="fas fa-clock"></i>
                            @elseif($task->status == 'in_progress')
                                <i class="fas fa-spinner"></i>
                            @else
                                <i class="fas fa-check"></i>
                            @endif
                            {{ ucfirst(str_replace('_', ' ', $task->status)) }}
                        </span>
                    </div>

                    <p class="task-description">
                        {{ $task->description ?: 'No description provided.' }}
                    </p>

                    <div class="task-actions">
                        <form action="{{ route('tasks.update', $task) }}" method="POST" class="flex-grow-1">
                            @csrf
                            @method('PUT')
                            <select name="status" class="status-select w-100" onchange="this.form.submit()">
                                <option value="pending" {{ $task->status == 'pending' ? 'selected' : '' }}>
                                    📋 Pending
                                </option>
                                <option value="in_progress" {{ $task->status == 'in_progress' ? 'selected' : '' }}>
                                    🔄 In Progress
                                </option>
                                <option value="completed" {{ $task->status == 'completed' ? 'selected' : '' }}>
                                    ✅ Completed
                                </option>
                            </select>
                        </form>

                        <form action="{{ route('tasks.destroy', $task) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-delete" onclick="return confirm('Are you sure?')">
                                <i class="fas fa-trash"></i>
                            </button>
                        </form>
                    </div>
                </div>
            @endforeach
        </div>
    @else
        <div class="empty-state">
            <i class="fas fa-clipboard-list"></i>
            <h3>No tasks yet!</h3>
            <p>Start by adding your first task above</p>
        </div>
    @endif
@endsection
