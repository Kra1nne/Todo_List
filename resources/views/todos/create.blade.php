@extends('layouts.app')

@section('title', 'Create Task')
@section('page-title', 'Create Task')
@section('page-subtitle', 'Add a new task to your list')

@section('content')

<div class="row justify-content-center">
    <div class="col-lg-7">
        <div class="card">
            <div class="card-header-custom">
                <div class="d-flex align-items-center gap-2">
                    <div style="width:32px;height:32px;border-radius:9px;background:#eef2ff;display:flex;align-items:center;justify-content:center;">
                        <i class="bi bi-plus-lg" style="color:#6366f1;"></i>
                    </div>
                    <span style="font-weight:700;font-size:.95rem;">New Task Details</span>
                </div>
                <a href="{{ route('todos.index') }}"
                   style="font-size:.82rem;color:var(--text-muted);text-decoration:none;">
                    <i class="bi bi-arrow-left me-1"></i>Back
                </a>
            </div>

            <div class="p-4">
                <form action="{{ route('todos.store') }}" method="POST">
                    @csrf

                    {{-- Title --}}
                    <div class="mb-4">
                        <label class="form-label">
                            Task Title <span style="color:#ef4444;">*</span>
                        </label>
                        <input type="text" name="title" value="{{ old('title') }}"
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
                                  placeholder="Add more details about this task...">{{ old('description') }}</textarea>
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
                                <option value="low"    {{ old('priority') === 'low'    ? 'selected' : '' }}>🟢 Low</option>
                                <option value="medium" {{ old('priority', 'medium') === 'medium' ? 'selected' : '' }}>🟡 Medium</option>
                                <option value="high"   {{ old('priority') === 'high'   ? 'selected' : '' }}>🔴 High</option>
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
                                <option value="pending"     {{ old('status', 'pending') === 'pending'     ? 'selected' : '' }}>⏳ Pending</option>
                                <option value="in_progress" {{ old('status') === 'in_progress' ? 'selected' : '' }}>🔄 In Progress</option>
                                <option value="completed"   {{ old('status') === 'completed'   ? 'selected' : '' }}>✅ Completed</option>
                            </select>
                            @error('status')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Due Date --}}
                        <div class="col-md-4">
                            <label class="form-label">Due Date</label>
                            <input type="date" name="due_date"
                                   value="{{ old('due_date') }}"
                                   class="form-control @error('due_date') is-invalid @enderror">
                            @error('due_date')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    {{-- Buttons --}}
                    <div class="d-flex gap-2 pt-2 border-top">
                        <button type="submit" class="btn-primary-custom">
                            <i class="bi bi-check-lg"></i> Create Task
                        </button>
                        <a href="{{ route('todos.index') }}"
                           class="btn btn-outline-secondary"
                           style="border-radius:10px;font-size:.88rem;padding:10px 18px;">
                            Cancel
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

@endsection
