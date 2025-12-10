<?php

namespace App\Http\Controllers;

use App\Http\Requests\TaskController\CreateTaskRequest;
use App\Http\Requests\TaskController\UpdateTaskRequest;
use App\Http\Resources\TaskResource;
use App\Models\Task;
use App\Traits\ResponsesTrait;

class TaskController extends Controller
{
    use ResponsesTrait;

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $tasks = Task::query()->get();
        return TaskResource::collection($tasks);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(CreateTaskRequest $request)
    {
        $data = $request->validated();
        $newTask = Task::create($data);

        return new TaskResource($newTask);
    }

    /**
     * Display the specified resource.
     */
    public function show(Task $task)
    {
        return new TaskResource($task);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateTaskRequest $request, Task $task)
    {
        $data = $request->validated();
        if ($task->update($data)) {
            return response()->json($this->successResponse());
        } else {
            return response()->json($this->errorResponse(__('task.update_error')), 500);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Task $task)
    {
        if ($task->delete()) {
            return response()->json($this->successResponse());
        } else {
            return response()->json($this->errorResponse(__('task.delete_error')), 500);
        }
    }
}
