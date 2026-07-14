<?php

namespace App\Http\Controllers;

use App\Actions\CompleteTask;
use App\Models\Task;
use Illuminate\Http\JsonResponse;

class CompleteTaskController extends Controller
{
    public function __invoke(CompleteTask $action, Task $task): JsonResponse
    {
        return response()->json($action->handle($task));
    }
}
