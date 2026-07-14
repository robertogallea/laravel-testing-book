<?php

namespace App\Actions;

use App\Models\Task;
use App\Models\User;
use App\Notifications\TaskAssignedNotification;

class AssignTask
{
    public function handle(Task $task, User $user): void
    {
        $task->assignee()->associate($user);
        $task->save();

        $user->notify(new TaskAssignedNotification($task));
    }
}
