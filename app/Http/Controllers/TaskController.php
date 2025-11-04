<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    public function index(Request $request)
    {
        $query = Task::query();

        if ($request->has('search')) {
            $search = $request->get('search');
            $query->where('title', 'like', "%$search%")
                  ->orWhere('description', 'like', "%$search%");
        }

        $tasks = $query->orderBy('due_date', 'asc')->get();
        return view('tasks.index', compact('tasks'));
    }

    public function create()
    {
        return view('tasks.create');
    }
    public function edit(Task $task)
{
    return view('tasks.edit', compact('task'));
}
public function destroy(Task $task)
{
    $task->delete(); // Delete the task from the database
    return redirect()->route('tasks.index')->with('success', 'Task deleted successfully.');
}public function update(Request $request, Task $task)
{
    // Validate input
    $request->validate([
        'title' => 'required|string|max:255',
        'description' => 'nullable|string',
        'status' => 'required|in:pending,in progress,completed',
        'due_date' => 'nullable|date',
    ]);

    // Update the task
    $task->update([
        'title' => $request->title,
        'description' => $request->description,
        'status' => $request->status,
        'due_date' => $request->due_date,
    ]);

    // Redirect back with success message
    return redirect()->route('tasks.index')->with('success', 'Task updated successfully.');
}

public function store(Request $request)
{
    // Validate input
    $request->validate([
        'title' => 'required|string|max:255',
        'description' => 'nullable|string',
        'status' => 'required|in:pending,in progress,completed',
        'due_date' => 'nullable|date',
    ]);

    // Create a new task
    Task::create([
        'title' => $request->title,
        'description' => $request->description,
        'status' => $request->status,
        'due_date' => $request->due_date,
    ]);

    // Redirect to index with success message
    return redirect()->route('tasks.index')->with('success', 'Task created successfully.');
}



    // (other CRUD methods go here)
}
