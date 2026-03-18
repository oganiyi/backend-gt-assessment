<?php

namespace App\Services;

use App\Enums\TaskStatus;
use App\Models\Task;

class TaskService
{
    /**
     * Create a new class instance.
     */
    public function __construct()
    {
        //
    }

    public function create(array $data, int $userId): Task
    {
        return Task::create([
            ...$data,
            'assigned_by' => $userId,
            'status' => TaskStatus::PENDING
        ]);
    }

    public function update(Task $task, array $data, int $userId): Task
    {
        if ($task->assigned_by !== $userId) {
            abort(403, 'Only assigner can update task');
        }

        $task->update($data);

        return $task;
    }

    public function updateStatus(Task $task, string $status, int $userId): Task
    {
        if ($task->assigned_to !== $userId) {
            abort(403, 'Only assignee can update status');
        }

        $task->update(['status' => $status]);

        return $task;
    }

    public function unassign(Task $task, int $userId): Task
    {
        if ($task->assigned_by !== $userId) {
            abort(403, 'Only assigner can unassign');
        }

        $task->update(['assigned_to' => null]);

        return $task;
    }

    public function delete(Task $task, int $userId): void
    {
        if ($task->assigned_by !== $userId) {
            abort(403, 'Only assigner can delete');
        }

        $task->delete();
    }
}
