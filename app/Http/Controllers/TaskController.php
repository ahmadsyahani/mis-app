<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use App\Models\Task; 
use Illuminate\Http\Request;
use Inertia\Inertia; 
use Inertia\Response;

class TaskController extends Controller
{

    public function index(): Response
    {
        return Inertia::render('Tasks/Index', [
            'tasks' => Task::all()
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
    $validated = $request->validate([
        'title' => 'required|string|max:255',
        'due_date' => 'required|date',
        'description' => 'nullable|string',
    ]);

    Task::create($validated);

    return redirect()->route('tasks.index')->with('message', 'Tugas berhasil ditambah!');
    }

    public function destroy(Task $task): RedirectResponse
{
    $task->delete();

    return redirect()->back()->with('message', 'Tugas berhasil dihapus');
}
}