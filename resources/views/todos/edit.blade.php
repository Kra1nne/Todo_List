@extends('layouts.app')

@section('title', 'Edit Task')
@section('page-title', 'Edit Task')
@section('page-subtitle', 'Update task #' . $todo->id)

@section('content')

<div class="row justify-content-center">
    <div class="col-lg-7">
        <div class="card">
            <div class="card-header-custom">
                <div class="d-flex align-items-center gap-2">
                    <div style="width:32px;height:32px;border-radius:9px;background:#fef3c7;display:flex;align-items:center;justify-content:center;">
                        <i class="bi bi-pencil" style="color:#d97706;"></i>
                    </div>
                    <div>
                        <span style="font-weight:700;font-size:.95rem;">Edit Task</span>
                        <span style="font-family:'DM Mono',monospace;font-size:.72rem;color:var(--text-muted);margin-left:8px;">#{{ $todo->id }}</span>
                    </div>
                </div>
                <a href="{{ route('todos.index') }}"
                   style="font-size:.82rem;color:var(--text-muted);text-decoration:none;">
                    <i class="bi bi-arrow-left me-1"></i>Back
                </a>
            </div>

            <div class="p-4">
                <form action="{{ route('todos.update', $todo) }}" method="POST">
                    @csrf
                    @method('PUT')

                    {{-- Title --}}
                    <div class="mb-4">
                        <label class="form-label">
                            Task Title <span style="color:#ef4444;">*</span>
                        </label>
                        <input type="text" name="title"
                               value="{{ old('title', $todo->title) }}"
                               class="form-control @error('title') is-invalid @enderror"
                               placeholder="What needs to be done?"
                               autofocus>
                        @error('title')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Description --}}
                    <div class="mb-4">
                        <label class="form-label">Description</label>
                        <textarea name="description" rows="3"
                                  class="form-control @error('description') is-invalid @enderror"
                                  placeholder="Add more details...">{{ old('description', $todo->description) }}</textarea>
                        @error('description')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="row g-3 mb-4">
                        {{-- Priority --}}
                        <div class="col-md-4">
                            <label class="form-label">Priority <span style="color:#ef4444;">*</span></label>
                            <select name="priority"
                                    class="form-select @error('priority') is-invalid @enderror">
                                <option value="low"    {{ old('priority', $todo->priority) === 'low'    ? 'selected' : '' }}>🟢 Low</option>
                                <option value="medium" {{ old('priority', $todo->priority) === 'medium' ? 'selected' : '' }}>🟡 Medium</option>
                                <option value="high"   {{ old('priority', $todo->priority) === 'high'   ? 'selected' : '' }}>🔴 High</option>
                            </select>
                            @error('priority')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Status --}}
                        <div class="col-md-4">
                            <label class="form-label">Status <span style="color:#ef4444;">*</span></label>
                            <select name="status"
                                    class="form-select @error('status') is-invalid @enderror">
                                <option value="pending"     {{ old('status', $todo->status) === 'pending'     ? 'selected' : '' }}>⏳ Pending</option>
                                <option value="in_progress" {{ old('status', $todo->status) === 'in_progress' ? 'selected' : '' }}>🔄 In Progress</option>
                                <option value="completed"   {{ old('status', $todo->status) === 'completed'   ? 'selected' : '' }}>✅ Completed</option>
                            </select>
                            @error('status')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Due Date --}}
                        <div class="col-md-4">
                            <label class="form-label">Due Date</label>
                            <input type="date" name="due_date"
                                   value="{{ old('due_date', $todo->due_date?->format('Y-m-d')) }}"
                                   class="form-control @error('due_date') is-invalid @enderror">
                            @error('due_date')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    {{-- Meta info --}}
                    <div class="mb-4 p-3" style="background:var(--surface-2);border-radius:10px;font-size:.78rem;color:var(--text-muted);">
                        <i class="bi bi-info-circle me-1"></i>
                        Created {{ $todo->created_at->diffForHumans() }}
                        @if($todo->updated_at != $todo->created_at)
                            · Last updated {{ $todo->updated_at->diffForHumans() }}
                        @endif
                    </div>

                    {{-- Buttons --}}
                    <div class="d-flex gap-2 pt-2 border-top">
                        <button type="submit" class="btn-primary-custom">
                            <i class="bi bi-check-lg"></i> Save Changes
                        </button>
                        <a href="{{ route('todos.show', $todo) }}"
                           class="btn btn-outline-secondary"
                           style="border-radius:10px;font-size:.88rem;padding:10px 18px;">
                            Cancel
                        </a>

                        {{-- Quick delete --}}
                        <form action="{{ route('todos.destroy', $todo) }}"
                              method="POST" class="ms-auto"
                              onsubmit="return confirm('Delete this task permanently?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                    class="btn btn-outline-danger"
                                    style="border-radius:10px;font-size:.88rem;padding:10px 16px;">
                                <i class="bi bi-trash me-1"></i>Delete
                            </button>
                        </form>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

@endsection
