<?php

use App\Actions\AssignTask;
use App\Models\Task;
use App\Models\User;
use App\Notifications\TaskAssignedNotification;
use Illuminate\Support\Facades\Notification;

it('notifies the assignee via mail and database with the expected data', function () {
    Notification::fake();

    $task = Task::factory()->create();
    $user = User::factory()->create();

    (new AssignTask)->handle($task, $user);

    Notification::assertSentTo($user, TaskAssignedNotification::class, function ($notification, $channels) use ($task) {
        return in_array('mail', $channels)
            && in_array('database', $channels)
            && $notification->task->is($task);
    });
});
