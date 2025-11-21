@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-10">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <span>My Todos</span>
                    <a href="{{ route('todos.create') }}" class="btn btn-primary btn-sm">Create New Todo</a>
                </div>

                <div class="card-body">
                    {{-- Success message --}}
                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    {{-- Show message if no todos --}}
                    @if($todos->isEmpty())
                        <div class="text-center py-5">
                            <p class="text-muted">No todos yet. Create your first one!</p>
                            <a href="{{ route('todos.create') }}" class="btn btn-primary">Create Todo</a>
                        </div>
                    @else
                        {{-- Todos table --}}
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th width="80">Status</th>
                                    <th>Title</th>
                                    <th width="120">Due Date</th>
                                    <th width="180">Completed At</th>
                                    <th width="180">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($todos as $todo)
                                <tr class="{{ $todo->is_completed ? 'table-success' : '' }}">
                                    <td>
                                        {{-- Toggle complete button --}}
                                        <form action="{{ route('todos.toggle', $todo) }}" method="POST">
                                            @csrf
                                            <button type="submit" class="btn btn-sm {{ $todo->is_completed ? 'btn-success' : 'btn-outline-secondary' }}" title="{{ $todo->is_completed ? 'Mark as incomplete' : 'Mark as complete' }}">
                                                {{ $todo->is_completed ? '✓' : '○' }}
                                            </button>
                                        </form>
                                    </td>
                                    <td>
                                        <strong class="{{ $todo->is_completed ? 'text-decoration-line-through' : '' }}">
                                            {{ $todo->title }}
                                        </strong>
                                        @if($todo->description)
                                            <br>
                                            <small class="text-muted">{{ Str::limit($todo->description, 60) }}</small>
                                        @endif
                                    </td>
                                    <td>{{ $todo->due_date->format('M d, Y') }}</td>
                                    <td>
                                        @if($todo->is_completed && $todo->completed_at)
                                            <small>{{ $todo->completed_at->format('M d, Y') }}<br>{{ $todo->completed_at->format('h:i A') }}</small>
                                        @else
                                            <span class="text-muted">-</span>
                                        @endif
                                    </td>
                                    <td>
                                        <a href="{{ route('todos.edit', $todo) }}" class="btn btn-sm btn-warning">Edit</a>
                                        
                                        <form action="{{ route('todos.destroy', $todo) }}" method="POST" class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure you want to delete this todo?')">Delete</button>
                                        </form>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection