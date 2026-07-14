<?php

use App\Enums\TaskStatus;
use App\Enums\WorkspaceRole;
use App\Models\Project;
use App\Models\Task;
use App\Models\User;
use App\Models\Workspace;

it('marks a task as completed', function () {
    $user = User::factory()->create();
    $workspace = Workspace::factory()->create();
    $workspace->members()->attach($user, ['role' => WorkspaceRole::Member->value]);
    $project = Project::factory()->for($workspace)->create();
    $task = Task::factory()->for($project)->inProgress()->create();

    $response = $this->actingAs($user)
        ->patch(route('tasks.complete', $task));

    $response->assertOk();
    expect($task->fresh()->status)->toBe(TaskStatus::Completed);
});
