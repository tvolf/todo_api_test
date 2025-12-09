<?php

namespace App\Http\Controllers;

use App\Http\Requests\TaskController\CreateTaskRequest;
use App\Http\Requests\TaskController\UpdateTaskRequest;
use App\Http\Resources\TaskResource;
use App\Models\Task;

class TaskController extends Controller
{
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
        Task::create($data);

        return response()->json(['data' => ['status' => 'ok']], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Task $task)
    {
        return new TaskResource(($task));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateTaskRequest $request, Task $task)
    {
        $data = $request->validated();
        if ($task->update($data)) {
            return response()->json(['data' => ['status' => 'ok']]);
        } else {
            return response()->json(['data' => ['status' => 'error', 'message' => 'Cannot update task']]);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Task $task)
    {
        if ($task->delete()) {
            return response()->json(['data' => ['status' => 'ok']]);
        } else {
            return response()->json(['data' => ['status' => 'error', 'message' => 'Cannot delete task']]);
        }
    }
}
