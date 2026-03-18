<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreTaskRequest;
use App\Http\Requests\UpdateTaskRequest;
use App\Http\Requests\UpdateTaskStatusRequest;
use App\Http\Resources\TaskResource;
use App\Models\Task;
use App\Services\TaskService;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    public function __construct(private TaskService $service) {
        // 
    }

    public function store(StoreTaskRequest $request)
    {
        $task = $this->service->create(
            $request->validated(),
            $request->auth_user_id
        );

        return new TaskResource($task);
    }

    public function index(Request $request)
    {
        $query = Task::query();

        if ($request->assignedTo) {
            $query->where('assigned_to', $request->assignedTo);
        }

        if ($request->status) {
            $query->where('status', $request->status);
        }

        return TaskResource::collection($query->latest()->paginate());
    }

    public function update(UpdateTaskRequest $request, Task $task)
    {
        $task = $this->service->update(
            $task,
            $request->validated(),
            $request->auth_user_id
        );

        return new TaskResource($task);
    }

    public function updateStatus(UpdateTaskStatusRequest $request, Task $task)
    {
        $task = $this->service->updateStatus(
            $task,
            $request->status,
            $request->auth_user_id
        );

        return new TaskResource($task);
    }

    public function unassign(Request $request, Task $task)
    {
        $task = $this->service->unassign($task, $request->auth_user_id);

        return new TaskResource($task);
    }

    public function destroy(Request $request, Task $task)
    {
        $this->service->delete($task, $request->auth_user_id);

        return response()->json([
            'status' => 'success',
            'message' => 'Task deleted successfully'
        ]);
    }
}
