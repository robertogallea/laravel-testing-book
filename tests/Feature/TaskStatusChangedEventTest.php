<?php

use App\Actions\CompleteTask;
use App\Enums\TaskStatus;
use App\Events\TaskStatusChanged;
use App\Models\Task;
use Illuminate\Support\Facades\Event;

it('dispatches the status change event on completion with the correct status', function () {
    Event::fake([TaskStatusChanged::class]);

    $task = Task::factory()->inProgress()->create();

    (new CompleteTask)->handle($task);

    Event::assertDispatched(TaskStatusChanged::class, function ($event) use ($task) {
        return $event->task->is($task)
            && $event->from === TaskStatus::InProgress
            && $event->to === TaskStatus::Completed;
    });
});
