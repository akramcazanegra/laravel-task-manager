<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    // List tasks
    public function index()
    {
        $tasks = Task::orderBy('priority', 'asc')->get();
        return view('tasks.index', compact('tasks'));
    }

    // Create task
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
        ]);

        $maxPriority = Task::max('priority') ?? 0;

        Task::create([
            'name' => $request->name,
            'priority' => $maxPriority + 1,
        ]);

        return redirect()->back();
    }

    // Edit task
    public function update(Request $request, Task $task)
    {
        $request->validate([
            'name' => 'required|string|max:255',
        ]);

        $task->update([
            'name' => $request->name,
        ]);

        return redirect()->back();
    }

    // Delete task
    public function destroy(Task $task)
    {
        $task->delete();

        return redirect()->back();
    }

    // Reorder tasks (drag and drop)
    public function reorder(Request $request)
    {
        $taskIds = $request->task_ids; // array of task IDs in new order
        foreach ($taskIds as $index => $id) {
            Task::where('id', $id)->update(['priority' => $index + 1]);
        }

        return response()->json(['success' => true]);
    }
}
