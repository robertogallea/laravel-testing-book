<?php

namespace App\Http\Controllers;

use App\Enums\TaskStatus;
use App\Models\Task;
use Illuminate\Http\JsonResponse;

class CompleteTaskController extends Controller
{
    public function __invoke(Task $task): JsonResponse
    {
        $task->status = TaskStatus::Completed;
        $task->completed_at = now();
        $task->save();

        return response()->json($task);
    }
}
