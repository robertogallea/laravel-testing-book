<?php

use App\Actions\CompleteTask;
use App\Events\TaskStatusChanged;
use App\Models\Task;
use Illuminate\Support\Facades\Event;

// Regression: TICKET-5099
// Context: two simultaneous requests completing the same task recorded
//          the status change twice (duplicate notification/report).
// Expected behavior: completion is idempotent, the event fires exactly once.
it('registers a task completion only once under concurrent requests', function () {
    Event::fake([TaskStatusChanged::class]);

    $task = Task::factory()->inProgress()->create();

    // Two instances loaded BEFORE either one writes: reproduces
    // the interleaving of the real race deterministically.
    $first = Task::find($task->id);
    $second = Task::find($task->id);

    (new CompleteTask)->handle($first);
    (new CompleteTask)->handle($second);

    Event::assertDispatchedTimes(TaskStatusChanged::class, 1);
});
