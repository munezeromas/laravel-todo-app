<?php

namespace App\Http\Controllers;

use App\Models\Todo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TodoController extends Controller
{
    // Make sure user is logged in
    public function __construct()
    {
        $this->middleware('auth');
    }

    // Show all todos
    public function index()
    {
        $todos = Auth::user()->todos()->latest()->get();
        return view('todos.index', compact('todos'));
    }

    // Show create form
    public function create()
    {
        return view('todos.create');
    }

    // Save new todo
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'due_date' => 'required|date|after_or_equal:today',
        ]);

        Auth::user()->todos()->create($validated);

        return redirect()->route('todos.index')
            ->with('success', 'Todo created successfully!');
    }

    // Show edit form
    public function edit(Todo $todo)
    {
        // Check if this todo belongs to the logged-in user
        if ($todo->user_id !== Auth::id()) {
            abort(403, 'Unauthorized');
        }
        
        return view('todos.edit', compact('todo'));
    }

    // Update todo
    public function update(Request $request, Todo $todo)
    {
        // Check if this todo belongs to the logged-in user
        if ($todo->user_id !== Auth::id()) {
            abort(403, 'Unauthorized');
        }

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'due_date' => 'required|date',
        ]);

        $todo->update($validated);

        return redirect()->route('todos.index')
            ->with('success', 'Todo updated successfully!');
    }

    // Delete todo
    public function destroy(Todo $todo)
    {
        // Check if this todo belongs to the logged-in user
        if ($todo->user_id !== Auth::id()) {
            abort(403, 'Unauthorized');
        }
        
        $todo->delete();

        return redirect()->route('todos.index')
            ->with('success', 'Todo deleted successfully!');
    }

    // Mark todo as complete/incomplete
    public function toggleComplete(Todo $todo)
    {
        // Check if this todo belongs to the logged-in user
        if ($todo->user_id !== Auth::id()) {
            abort(403, 'Unauthorized');
        }

        $todo->update([
            'is_completed' => !$todo->is_completed,
            'completed_at' => !$todo->is_completed ? now() : null
        ]);

        return redirect()->route('todos.index')
            ->with('success', 'Todo status updated!');
    }
}