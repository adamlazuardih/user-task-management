<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\Request;
use App\Services\TaskService;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;

class TaskController extends Controller
{
    protected $taskService;

    public function __construct(TaskService $taskService)
    {
        $this->taskService = $taskService;
    }

    public function index(Request $request): JsonResponse
    {
        $filters = [
            'status' => $request->get('status', '')
        ];

        $tasks = $this->taskService->userTask(Auth::user(), $filters);

        return response()->json([
            'data' => $tasks
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'status' => 'required|in:to-do,in-progress,done'
        ]);

        $validated['user_id'] = Auth::id();

        $task = $this->taskService->createTask($validated);

        return response()->json([
            'message' => 'Task berhasil dibuat!',
            'task' => $task
        ], 201);
    }

    public function update(Request $request, Task $task): JsonResponse
    {
        if(!$this->taskService->userModifyTask(Auth::user(), $task)){
            abort(403, 'Tidak terdaftar untuk update task ini');
        }

        $validated = $request->validate([
            'title' => 'sometimes|required|string|max:255',
            'description' => 'nullable|string',
            'status' => 'sometimes|in:to-do,in-progress,done'
        ]);

        $this->taskService->updateTask($task, $validated);

        return response()->json([
            'message' => 'Task berhasil di-update!',
            'task' => $task->fresh()
        ]);
    }

    public function destroy(Task $task): JsonResponse
    {
        if(!$this->taskService->userModifyTask(Auth::user(), $task)){
            abort(403, 'Tidak terdaftar untuk menghapus task ini');
        }

        $this->taskService->deleteTask($task);

        return response()->json([
            'message' => 'Task berhasil dihapus!'
        ]);
    }
}
