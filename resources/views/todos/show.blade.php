@extends('layouts.app')

@section('title', $todo->title)
@section('page-title', 'Task Details')
@section('page-subtitle', 'Viewing task #' . $todo->id)

@section('content')

<div class="row justify-content-center">
    <div class="col-lg-7">
        <div class="card">
            {{-- Header --}}
            <div class="card-header-custom">
                <div class="d-flex align-items-center gap-2">
                    <div style="width:32px;height:32px;border-radius:9px;background:#d1fae5;display:flex;align-items:center;justify-content:center;">
                        <i class="bi bi-eye" style="color:#059669;"></i>
                    </div>
                    <span style="font-weight:700;font-size:.95rem;">Task Details</span>
                </div>
                <a href="{{ route('todos.index') }}"
                   style="font-size:.82rem;color:var(--text-muted);text-decoration:none;">
                    <i class="bi bi-arrow-left me-1"></i>Back to list
                </a>
            </div>

            <div class="p-4">
                {{-- Title + Badges --}}
                <div class="mb-4">
                    <div class="d-flex flex-wrap gap-2 mb-3">
                        <span class="badge {{ $todo->getPriorityBadgeClass() }}">
                            {{ ucfirst($todo->priority) }} Priority
                        </span>
                        <span class="badge {{ $todo->getStatusBadgeClass() }}">
                            {{ ucwords(str_replace('_', ' ', $todo->status)) }}
                        </span>
                        @if($todo->isOverdue())
                            <span class="badge badge-overdue">
                                <i class="bi bi-exclamation-circle me-1"></i>Overdue
                            </span>
                        @endif
                    </div>
                    <h4 style="font-weight:800;font-size:1.3rem;letter-spacing:-.3px;
                               {{ $todo->status === 'completed' ? 'text-decoration:line-through;color:var(--text-muted);' : '' }}">
                        {{ $todo->title }}
                    </h4>
                </div>

                {{-- Description --}}
                @if($todo->description)
                    <div class="mb-4 p-3"
                         style="background:var(--surface-2);border-radius:10px;border-left:3px solid var(--primary);">
                        <div style="font-size:.72rem;font-weight:700;text-transform:uppercase;
                                    letter-spacing:.8px;color:var(--text-muted);margin-bottom:6px;">
                            Description
                        </div>
                        <p style="font-size:.9rem;margin-bottom:0;line-height:1.7;">
                            {{ $todo->description }}
                        </p>
                    </div>
                @endif

                {{-- Meta grid --}}
                <div class="row g-3 mb-4">
                    <div class="col-6">
                        <div class="p-3" style="background:var(--surface-2);border-radius:10px;">
                            <div style="font-size:.68rem;font-weight:700;text-transform:uppercase;
                                        letter-spacing:.8px;color:var(--text-muted);margin-bottom:4px;">
                                Due Date
                            </div>
                            <div style="font-weight:600;font-size:.9rem;
                                        {{ $todo->isOverdue() ? 'color:#ef4444;' : '' }}">
                                @if($todo->due_date)
                                    <i class="bi bi-calendar3 me-1"></i>
                                    {{ $todo->due_date->format('F d, Y') }}
                                    @if($todo->isOverdue())
                                        <div style="font-size:.72rem;font-weight:400;margin-top:2px;">
                                            {{ $todo->due_date->diffForHumans() }} overdue
                                        </div>
                                    @endif
                                @else
                                    <span style="color:var(--text-muted);">No due date</span>
                                @endif
                            </div>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="p-3" style="background:var(--surface-2);border-radius:10px;">
                            <div style="font-size:.68rem;font-weight:700;text-transform:uppercase;
                                        letter-spacing:.8px;color:var(--text-muted);margin-bottom:4px;">
                                Created
                            </div>
                            <div style="font-weight:600;font-size:.9rem;">
                                <i class="bi bi-clock me-1"></i>
                                {{ $todo->created_at->format('M d, Y') }}
                                <div style="font-size:.72rem;font-weight:400;color:var(--text-muted);margin-top:2px;">
                                    {{ $todo->created_at->diffForHumans() }}
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Actions --}}
                <div class="d-flex gap-2 pt-2 border-top">
                    <a href="{{ route('todos.edit', $todo) }}" class="btn-primary-custom">
                        <i class="bi bi-pencil"></i> Edit Task
                    </a>
                    <a href="{{ route('todos.index') }}"
                       class="btn btn-outline-secondary"
                       style="border-radius:10px;font-size:.88rem;padding:10px 18px;">
                        <i class="bi bi-list-task me-1"></i>All Tasks
                    </a>
                    <form action="{{ route('todos.destroy', $todo) }}"
                          method="POST" class="ms-auto"
                          onsubmit="return confirm('Delete this task?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit"
                                class="btn btn-outline-danger"
                                style="border-radius:10px;font-size:.88rem;padding:10px 16px;">
                            <i class="bi bi-trash"></i>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
