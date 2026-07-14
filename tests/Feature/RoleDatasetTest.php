<?php

use App\Enums\WorkspaceRole;
use App\Models\Project;
use App\Models\Task;
use App\Models\User;
use App\Models\Workspace;

it('authenticates a workspace user in any role', function (WorkspaceRole $role) {
    $user = User::factory()->create();
    $workspace = Workspace::factory()->create();
    $workspace->members()->attach($user, ['role' => $role->value]);
    $project = Project::factory()->for($workspace)->create();
    $task = Task::factory()->for($project)->inProgress()->create();

    $this->actingAs($user)
        ->patch(route('tasks.complete', $task))
        ->assertOk();
})->with([
    'owner' => WorkspaceRole::Owner,
    'member' => WorkspaceRole::Member,
    'guest' => WorkspaceRole::Guest,
]);
