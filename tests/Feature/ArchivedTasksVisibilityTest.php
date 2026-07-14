<?php

use App\Enums\TaskStatus;
use App\Enums\WorkspaceRole;
use App\Models\Project;
use App\Models\Task;
use App\Models\User;
use App\Models\Workspace;
use Laravel\Sanctum\Sanctum;

// Regression: TICKET-4821
// Context: the project task listing also returned archived tasks.
// Expected behavior: the endpoint excludes tasks with the "archived" status.
it('does not include archived tasks in the project task listing', function () {
    $user = User::factory()->create();
    $workspace = Workspace::factory()->create();
    $workspace->members()->attach($user, ['role' => WorkspaceRole::Member->value]);
    $project = Project::factory()->for($workspace)->create();

    $active = Task::factory()->for($project)->inProgress()->create();
    Task::factory()->for($project)->archived()->create();

    Sanctum::actingAs($user);

    $response = $this->getJson(route('api.projects.tasks', $project));

    $response->assertOk();
    $response->assertJsonCount(1);
    $response->assertJsonFragment(['id' => $active->id]);
    $response->assertJsonMissing(['status' => TaskStatus::Archived->value]);
});
