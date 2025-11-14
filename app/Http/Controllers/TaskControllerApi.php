<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TaskControllerApi extends Controller
{
    public function index()
    {
        $tasks = auth()->user()->latest()->get();

        return response()->json([
            'tasks' => 'success',
            'data' => $tasks,
        ]);
    }

    public function store(Request $request)
    {

        $validated = $request->validate([
            'title' => 'required|string|max:50',
            'description' => 'nullable|string|max:250',
            'completed' => 'boolean',
        ]);

        $data = Auth::user()->tasks()->create($validated);


        return response()->json([
            'tasks' => 'success',
            'data' => $data
        ]);
    }

    public function show($tasks)
    {

        $tasks = Task::findOrFail($tasks);

        return response()->json([
            'success' => 'success',
            'data' => $tasks
        ]);
    }
}
