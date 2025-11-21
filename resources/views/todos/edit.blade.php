@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">Edit Todo</div>

                <div class="card-body">
                    <form action="{{ route('todos.update', $todo) }}" method="POST">
                        @csrf
                        @method('PUT')

                        {{-- Title field --}}
                        <div class="mb-3">
                            <label for="title" class="form-label">Title <span class="text-danger">*</span></label>
                            <input 
                                type="text" 
                                class="form-control @error('title') is-invalid @enderror" 
                                id="title" 
                                name="title" 
                                value="{{ old('title', $todo->title) }}" 
                                placeholder="Enter todo title"
                                required
                            >
                            @error('title')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Description field --}}
                        <div class="mb-3">
                            <label for="description" class="form-label">Description <small class="text-muted">(Optional)</small></label>
                            <textarea 
                                class="form-control @error('description') is-invalid @enderror" 
                                id="description" 
                                name="description" 
                                rows="4"
                                placeholder="Add more details about this todo..."
                            >{{ old('description', $todo->description) }}</textarea>
                            @error('description')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Due Date field --}}
                        <div class="mb-3">
                            <label for="due_date" class="form-label">Due Date <span class="text-danger">*</span></label>
                            <input 
                                type="date" 
                                class="form-control @error('due_date') is-invalid @enderror" 
                                id="due_date" 
                                name="due_date" 
                                value="{{ old('due_date', $todo->due_date->format('Y-m-d')) }}"
                                required
                            >
                            @error('due_date')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <small class="text-muted">Choose when this todo should be completed</small>
                        </div>

                        {{-- Show completion status --}}
                        @if($todo->is_completed)
                            <div class="alert alert-success">
                                <strong>Status:</strong> This todo is completed
                                @if($todo->completed_at)
                                    (on {{ $todo->completed_at->format('M d, Y \a\t h:i A') }})
                                @endif
                            </div>
                        @endif

                        {{-- Buttons --}}
                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-save"></i> Update Todo
                            </button>
                            <a href="{{ route('todos.index') }}" class="btn btn-secondary">Cancel</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection