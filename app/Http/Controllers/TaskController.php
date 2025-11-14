<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $status = $request->query('status', 'all');

        $tasksQuery = Auth::user()->tasks()->latest();

        if ($status === 'completed') {
            $tasksQuery->where('completed', 1);
        } elseif ($status === 'pending') {
            $tasksQuery->where('completed', 0);
        }


        $tasks = $tasksQuery->get();




        return view('tasks.index', compact('tasks', 'status'));
    }


    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('tasks.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:50',
            'description' => 'nullable|string|max:250',
            'completed' => 'boolean',
        ]);

        Auth::user()->tasks()->create($validated);

        return redirect()->route('tasks.create')
            ->with('success', 'Task created successfully!');
    }


    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $tasks = Task::findOrFail($id);
        return view('tasks.show', compact('tasks'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {

        $tasks = Task::findOrFail($id);
        return view('tasks.update', compact('tasks'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:50',
            'description' => 'nullable|string|max:250',
            'completed' => 'boolean',
        ]);

        $tasks = Task::findOrFail($id);
        $tasks->update($validated);
        return redirect()->route('tasks.index')->with('success', 'Task Update successfully!');
    }

    /**
     * Remove the specified resource from storage.
     */


    public function destroy($id)
    {
        $task = Task::findOrFail($id);
        $task->delete();

        return redirect()->route('tasks.index')
            ->with('success', 'Task deleted successfully!');
    }
}
