<?php

use App\Enums\WorkspaceRole;
use App\Models\Project;
use App\Models\User;
use App\Models\Workspace;

it('rejects a task without a title', function () {
    $user = User::factory()->create();
    $workspace = Workspace::factory()->create();
    $workspace->members()->attach($user, ['role' => WorkspaceRole::Member->value]);
    $project = Project::factory()->for($workspace)->create();

    $response = $this->actingAs($user)
        ->post(route('tasks.store', $project), ['title' => '']);

    $response->assertInvalid(['title']);
    $this->assertDatabaseCount('tasks', 0);
});

it('uses the custom validation message for a missing title', function () {
    $user = User::factory()->create();
    $workspace = Workspace::factory()->create();
    $workspace->members()->attach($user, ['role' => WorkspaceRole::Member->value]);
    $project = Project::factory()->for($workspace)->create();

    $response = $this->actingAs($user)
        ->post(route('tasks.store', $project), ['title' => '']);

    $response->assertInvalid([
        'title' => 'The task title is required.',
    ]);
});

it('accepts a task with valid data', function () {
    $user = User::factory()->create();
    $workspace = Workspace::factory()->create();
    $workspace->members()->attach($user, ['role' => WorkspaceRole::Member->value]);
    $project = Project::factory()->for($workspace)->create();

    $response = $this->actingAs($user)
        ->post(route('tasks.store', $project), ['title' => 'Draft the plan']);

    $response->assertValid();
    $response->assertRedirect(route('projects.show', $project));
    $this->assertDatabaseHas('tasks', [
        'title' => 'Draft the plan',
        'project_id' => $project->id,
    ]);
});

it('looks like it tests validation but proves nothing (false positive)', function () {
    $user = User::factory()->create();
    $workspace = Workspace::factory()->create();
    $workspace->members()->attach($user, ['role' => WorkspaceRole::Member->value]);
    $project = Project::factory()->for($workspace)->create();

    // I submit invalid data, but then settle for an assertion that does not check
    // WHICH field failed: this test stays green even if what broke were a field
    // completely different from the one I meant to protect.
    $response = $this->actingAs($user)
        ->post(route('tasks.store', $project), ['title' => '']);

    $response->assertInvalid();
});
