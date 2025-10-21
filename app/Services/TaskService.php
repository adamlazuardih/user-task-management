<?php

namespace App\Services;

use App\Models\Task;
use Illuminate\Database\Eloquent\Collection;

class TaskService
{
    public function userTask($user, array $filters = []): Collection
    {
        $query = Task::with('user');

        if ($user->isUser()) {
            $query->where('user_id', $user->id);
        }

        if (!empty($filters['status'])) {
            $query->where('status', $filters['status']);
        }
        return $query->orderBy('created_at', 'desc')->get();
    }

    public function createTask(array $data): Task
    {
        return Task::create($data);
    }

    public function updateTask(Task $task, array $data): bool
    {
        return $task->update($data);
    }

    public function deleteTask(Task $task): bool
    {
        return $task->delete();
    }

    public function userModifyTask($user, Task $task): bool
    {
        return $user->isAdmin() || $task->user_id === $user->id;
    }
}
