<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreTaskRequest;
use App\Http\Requests\UpdateTaskRequest;
use App\Models\Task;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class TaskController extends Controller
{
    public function index(Request $request): View
    {
        if (Gate::allows('view-all-tasks')) {
            $tasks = Task::with('user')->latest()->get();
        } else {
            $tasks = $request->user()->tasks()->latest()->get();
        }

        return view('tasks.index', compact('tasks'));
    }

    public function create(): View
    {
        return view('tasks.create');
    }

    public function store(StoreTaskRequest $request): RedirectResponse
    {
        $validated = $request->validated();
        $validated['is_completed'] = $request->boolean('is_completed');

        $request->user()->tasks()->create($validated);

        return redirect()
            ->route('tasks.index')
            ->with('success', 'Task created successfully.');
    }

    public function show(Task $task): View|RedirectResponse
    {
        if (Gate::denies('manage-task', $task)) {
            return redirect()
                ->route('tasks.index')
                ->with('error', 'You are not authorized to view this task.');
        }

        return view('tasks.show', compact('task'));
    }

    public function edit(Task $task): View|RedirectResponse
    {
        if (Gate::denies('manage-task', $task)) {
            return redirect()
                ->route('tasks.index')
                ->with('error', 'You are not authorized to edit this task.');
        }

        return view('tasks.edit', compact('task'));
    }

    public function update(UpdateTaskRequest $request, Task $task): RedirectResponse
    {
        if (Gate::denies('manage-task', $task)) {
            return redirect()
                ->route('tasks.index')
                ->with('error', 'You are not authorized to update this task.');
        }

        $validated = $request->validated();
        $validated['is_completed'] = $request->boolean('is_completed');

        $task->update($validated);

        return redirect()
            ->route('tasks.index')
            ->with('success', 'Task updated successfully.');
    }

    public function destroy(Task $task): RedirectResponse
    {
        if (Gate::denies('manage-task', $task)) {
            return redirect()
                ->route('tasks.index')
                ->with('error', 'You are not authorized to delete this task.');
        }

        $task->delete();

        return redirect()
            ->route('tasks.index')
            ->with('success', 'Task deleted successfully.');
    }
}
