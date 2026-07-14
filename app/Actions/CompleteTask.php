<?php

namespace App\Actions;

use App\Enums\TaskStatus;
use App\Events\TaskStatusChanged;
use App\Models\Task;

class CompleteTask
{
    public function handle(Task $task): Task
    {
        // Idempotency: re-read the actual state before deciding.
        // If the task is already completed, do not record it again.
        if ($task->fresh()?->status === TaskStatus::Completed) {
            return $task;
        }

        $previous = $task->status;

        $task->status = TaskStatus::Completed;
        $task->completed_at = now();
        $task->save();

        TaskStatusChanged::dispatch($task, $previous, TaskStatus::Completed);

        return $task;
    }
}
