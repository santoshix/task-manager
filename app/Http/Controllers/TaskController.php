<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TaskController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->query('search', '');
        $search = is_string($search) ? trim($search) : '';

        $status = $request->query('status', '');

        if (!in_array($status, ['pending', 'completed'], true)) {
            $status = '';
        }

        $query = Task::query();

        if ($search !== '') {
            $query->where('title', 'like', '%' . $search . '%');
        }

        if ($status !== '') {
            $query->where('status', $status);
        }

        $tasks = $query->orderBy('position')
            ->orderBy('id')
            ->paginate(10)
            ->withQueryString();

        $total = Task::count();
        $completed = Task::where('status', 'completed')->count();
        $pending = $total - $completed;

        $filtered = $search !== '' || $status !== '';

        return view('tasks.index', compact(
            'tasks', 'total', 'completed', 'pending',
            'search', 'status', 'filtered'
        ));
    }

    public function create()
    {
        return view('tasks.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string|max:5000',
            'status' => 'required|in:pending,completed',
        ]);

        $validated['position'] = (Task::max('position') ?? 0) + 1;

        Task::create($validated);

        return redirect()->route('tasks.index')
            ->with('success', 'Task created successfully!');
    }

    public function edit(Task $task)
    {
        return view('tasks.edit', compact('task'));
    }

    public function update(Request $request, Task $task)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string|max:5000',
            'status' => 'required|in:pending,completed',
        ]);

        $task->update($validated);

        return redirect()->route('tasks.index')
            ->with('success', 'Task updated successfully!');
    }

    public function destroy(Task $task)
    {
        $task->delete();

        return redirect()->route('tasks.index')
            ->with('success', 'Task deleted successfully!');
    }

    public function toggleStatus(Task $task)
    {
        $task->update([
            'status' => $task->status === 'pending'
                ? 'completed'
                : 'pending',
        ]);

        return redirect()->route('tasks.index')
            ->with('success', 'Task status updated!');
    }

    public function reorder(Request $request)
    {
        $validated = $request->validate([
            'ids' => 'required|array|min:1|max:10',
            'ids.*' => 'required|integer|distinct|exists:tasks,id',
            'page' => 'required|integer|min:1|max:1000000',
        ]);

        DB::transaction(function () use ($validated) {
            $allIds = Task::orderBy('position')
                ->orderBy('id')
                ->pluck('id')
                ->all();

            $offset = ($validated['page'] - 1) * 10;

            $ids = array_map('intval', $validated['ids']);
            $expected = array_slice($allIds, $offset, 10);
            $provided = $ids;

            sort($expected);
            sort($provided);

            abort_if($expected !== $provided, 409,
                'Task list changed. Please refresh.');

            array_splice($allIds, $offset, count($ids), $ids);

            foreach ($allIds as $position => $id) {
                Task::whereKey($id)
                    ->where('position', '!=', $position + 1)
                    ->update(['position' => $position + 1]);
            }
        });

        return response()->json([
            'message' => 'Task order saved successfully.'
        ]);
    }
}