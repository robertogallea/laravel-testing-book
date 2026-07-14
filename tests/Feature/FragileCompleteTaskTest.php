<?php

use App\Enums\WorkspaceRole;
use App\Models\Project;
use App\Models\Task;
use App\Models\User;
use App\Models\Workspace;

it('marks a task as completed (fragile version)', function () {
    $this->freezeTime();

    $user = User::factory()->create();
    $workspace = Workspace::factory()->create();
    $workspace->members()->attach($user, ['role' => WorkspaceRole::Member->value]);
    $project = Project::factory()->for($workspace)->create();
    $task = Task::factory()->for($project)->inProgress()->create();

    $response = $this->actingAs($user)
        ->patch(route('tasks.complete', $task));

    // Clings to the MECHANISM: the completed_at column and its exact value.
    $this->assertDatabaseHas('tasks', [
        'id' => $task->id,
        'status' => 'completed',
        'completed_at' => now()->toDateTimeString(),
    ]);

    // Clings to the SHAPE of the response: every internal field of the model.
    $task = $task->fresh();
    $response->assertExactJson([
        'id' => $task->id,
        'project_id' => $project->id,
        'title' => $task->title,
        'status' => 'completed',
        'completed_at' => $task->completed_at->toISOString(),
        'created_at' => $task->created_at->toISOString(),
        'updated_at' => $task->updated_at->toISOString(),
        'assigned_to' => $task->assigned_to,
    ]);
});
