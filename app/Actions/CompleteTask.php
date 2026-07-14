<?php

namespace App\Actions;

use App\Enums\TaskStatus;
use App\Models\Task;

class CompleteTask
{
    public function handle(Task $task): Task
    {
        $task->status = TaskStatus::Completed;
        $task->completed_at = now();
        $task->save();

        return $task;
    }
}
