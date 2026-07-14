<?php

use App\Actions\CompleteTask;
use App\Enums\TaskStatus;
use App\Models\Task;

it('marks an in progress task as completed', function () {
    $task = Task::factory()->inProgress()->create();

    $result = (new CompleteTask)->handle($task);

    expect($result->status)->toBe(TaskStatus::Completed)
        ->and($result->completed_at)->not->toBeNull();
});
