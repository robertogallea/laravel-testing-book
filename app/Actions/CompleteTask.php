<?php

namespace App\Actions;

use App\Enums\TaskStatus;
use App\Events\TaskStatusChanged;
use App\Models\Task;

class CompleteTask
{
    public function handle(Task $task): Task
    {
        $previous = $task->status;

        $task->status = TaskStatus::Completed;
        $task->completed_at = now();
        $task->save();

        TaskStatusChanged::dispatch($task, $previous, TaskStatus::Completed);

        return $task;
    }
}
