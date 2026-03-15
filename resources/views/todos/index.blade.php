@extends('layouts.app')

@section('title', 'All Tasks')
@section('page-title', 'All Tasks')
@section('page-subtitle', 'You have ' . $stats['total'] . ' total tasks · ' . $stats['pending'] . ' pending')

@section('content')

{{-- ── STAT CARDS ── --}}
<div class="row g-3 mb-4">
    <div class="col-6 col-md-3">
        <div class="stat-card">
            <div class="d-flex justify-content-between align-items-start mb-3">
                <div class="stat-icon" style="background:#eef2ff;">
                    <i class="bi bi-list-task" style="color:#6366f1;"></i>
                </div>
            </div>
            <div class="stat-value" style="color:#6366f1;">{{ $stats['total'] }}</div>
            <div class="stat-label">Total Tasks</div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="stat-card">
            <div class="d-flex justify-content-between align-items-start mb-3">
                <div class="stat-icon" style="background:#f1f5f9;">
                    <i class="bi bi-circle" style="color:#64748b;"></i>
                </div>
            </div>
            <div class="stat-value" style="color:#64748b;">{{ $stats['pending'] }}</div>
            <div class="stat-label">Pending</div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="stat-card">
            <div class="d-flex justify-content-between align-items-start mb-3">
                <div class="stat-icon" style="background:#dbeafe;">
                    <i class="bi bi-arrow-clockwise" style="color:#2563eb;"></i>
                </div>
            </div>
            <div class="stat-value" style="color:#2563eb;">{{ $stats['in_progress'] }}</div>
            <div class="stat-label">In Progress</div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="stat-card">
            <div class="d-flex justify-content-between align-items-start mb-3">
                <div class="stat-icon" style="background:#d1fae5;">
                    <i class="bi bi-check-circle" style="color:#059669;"></i>
                </div>
            </div>
            <div class="stat-value" style="color:#059669;">{{ $stats['completed'] }}</div>
            <div class="stat-label">Completed</div>
        </div>
    </div>
</div>

{{-- ── FILTER BAR ── --}}
<div class="filter-bar mb-4">
    <form method="GET" action="{{ route('todos.index') }}" class="row g-2 align-items-end">
        <div class="col-md-4">
            <label class="form-label">
                <i class="bi bi-search me-1"></i>Search Tasks
            </label>
            <input type="text" name="search" value="{{ request('search') }}"
                   class="form-control" placeholder="Type to search...">
        </div>
        <div class="col-md-3">
            <label class="form-label">
                <i class="bi bi-funnel me-1"></i>Status
            </label>
            <select name="status" class="form-select">
                <option value="">All Statuses</option>
                <option value="pending"     {{ request('status') === 'pending'     ? 'selected' : '' }}>Pending</option>
                <option value="in_progress" {{ request('status') === 'in_progress' ? 'selected' : '' }}>In Progress</option>
                <option value="completed"   {{ request('status') === 'completed'   ? 'selected' : '' }}>Completed</option>
            </select>
        </div>
        <div class="col-md-3">
            <label class="form-label">
                <i class="bi bi-flag me-1"></i>Priority
            </label>
            <select name="priority" class="form-select">
                <option value="">All Priorities</option>
                <option value="high"   {{ request('priority') === 'high'   ? 'selected' : '' }}>🔴 High</option>
                <option value="medium" {{ request('priority') === 'medium' ? 'selected' : '' }}>🟡 Medium</option>
                <option value="low"    {{ request('priority') === 'low'    ? 'selected' : '' }}>🟢 Low</option>
            </select>
        </div>
        <div class="col-md-2 d-flex gap-2">
            <button type="submit" class="btn-primary-custom flex-fill justify-content-center">
                <i class="bi bi-search"></i> Filter
            </button>
            <a href="{{ route('todos.index') }}" class="btn btn-outline-secondary" style="border-radius:10px;font-size:.85rem;">
                <i class="bi bi-x"></i>
            </a>
        </div>
    </form>
</div>

{{-- ── TASKS TABLE ── --}}
<div class="card">
    <div class="card-header-custom">
        <div class="d-flex align-items-center gap-2">
            <i class="bi bi-table text-muted" style="font-size:1rem;"></i>
            <span style="font-weight:700;font-size:.95rem;">
                Task List
                @if(request('search') || request('status') || request('priority'))
                    <span class="badge badge-status-progress ms-1">Filtered</span>
                @endif
            </span>
        </div>
        <span style="font-size:.8rem;color:var(--text-muted);">
            {{ $todos->total() }} result{{ $todos->total() !== 1 ? 's' : '' }}
        </span>
    </div>

    @if($todos->isEmpty())
        <div class="empty-state">
            <div class="empty-icon">📋</div>
            <h5 style="font-weight:700;margin-bottom:6px;">No tasks found</h5>
            <p style="color:var(--text-muted);font-size:.88rem;margin-bottom:20px;">
                {{ request('search') || request('status') || request('priority')
                    ? 'Try adjusting your filters.'
                    : 'Start by creating your first task!' }}
            </p>
            <a href="{{ route('todos.create') }}" class="btn-primary-custom">
                <i class="bi bi-plus-lg"></i> Create Task
            </a>
        </div>
    @else
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Task</th>
                        <th>Priority</th>
                        <th>Status</th>
                        <th>Due Date</th>
                        <th>Created</th>
                        <th class="text-center">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($todos as $todo)
                    <tr>
                        <td>
                            <span style="font-family:'DM Mono',monospace;font-size:.75rem;color:var(--text-muted);">
                                #{{ $todo->id }}
                            </span>
                        </td>
                        <td style="max-width:280px;">
                            <div class="todo-title {{ $todo->status === 'completed' ? 'completed' : '' }}">
                                {{ $todo->title }}
                            </div>
                            @if($todo->description)
                                <div class="todo-desc">{{ $todo->description }}</div>
                            @endif
                        </td>
                        <td>
                            <span class="badge {{ $todo->getPriorityBadgeClass() }}">
                                {{ ucfirst($todo->priority) }}
                            </span>
                        </td>
                        <td>
                            <span class="badge {{ $todo->getStatusBadgeClass() }}">
                                {{ ucwords(str_replace('_', ' ', $todo->status)) }}
                            </span>
                        </td>
                        <td>
                            @if($todo->due_date)
                                <span class="due-chip {{ $todo->isOverdue() ? 'overdue' : '' }}">
                                    @if($todo->isOverdue())
                                        <i class="bi bi-exclamation-circle me-1"></i>
                                    @else
                                        <i class="bi bi-calendar3 me-1"></i>
                                    @endif
                                    {{ $todo->due_date->format('M d, Y') }}
                                </span>
                            @else
                                <span style="color:var(--text-muted);font-size:.75rem;">—</span>
                            @endif
                        </td>
                        <td>
                            <span class="due-chip">
                                {{ $todo->created_at->format('M d') }}
                            </span>
                        </td>
                        <td>
                            <div class="d-flex justify-content-center gap-1">
                                {{-- View --}}
                                <a href="{{ route('todos.show', $todo) }}"
                                   class="btn-action success" title="View">
                                    <i class="bi bi-eye"></i>
                                </a>
                                {{-- Edit --}}
                                <a href="{{ route('todos.edit', $todo) }}"
                                   class="btn-action" title="Edit">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                {{-- Delete --}}
                                <form action="{{ route('todos.destroy', $todo) }}"
                                      method="POST" class="d-inline"
                                      onsubmit="return confirm('Delete this task?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn-action danger" title="Delete">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        {{-- Pagination --}}
        @if($todos->hasPages())
            <div class="p-3 border-top d-flex justify-content-between align-items-center">
                <span style="font-size:.8rem;color:var(--text-muted);">
                    Showing {{ $todos->firstItem() }}–{{ $todos->lastItem() }} of {{ $todos->total() }}
                </span>
                {{ $todos->links() }}
            </div>
        @endif
    @endif
</div>

@endsection
