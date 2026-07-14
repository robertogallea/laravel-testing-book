<?php

use App\Enums\WorkspaceRole;
use App\Models\Project;
use App\Models\User;
use App\Models\Workspace;

it('lets a workspace member open the project page', function () {
    $user = User::factory()->create();
    $workspace = Workspace::factory()->create();
    $workspace->members()->attach($user, ['role' => WorkspaceRole::Member->value]);
    $project = Project::factory()->for($workspace)->create();

    $response = $this->actingAs($user)
        ->get(route('projects.show', $project));

    $response->assertOk();
});

it('blocks a non-member from the project page', function () {
    $outsider = User::factory()->create();
    $workspace = Workspace::factory()->create();
    $project = Project::factory()->for($workspace)->create();

    // The user is authenticated but does not belong to the project's workspace.
    $response = $this->actingAs($outsider)
        ->get(route('projects.show', $project));

    $response->assertForbidden();
});

it('lets a member update a project of their workspace', function () {
    $user = User::factory()->create();
    $workspace = Workspace::factory()->create();
    $workspace->members()->attach($user, ['role' => WorkspaceRole::Member->value]);
    $project = Project::factory()->for($workspace)->create(['name' => 'Old name']);

    $response = $this->actingAs($user)
        ->patch(route('projects.update', $project), ['name' => 'New name']);

    $response->assertRedirect(route('projects.show', $project));
    $this->assertDatabaseHas('projects', [
        'id' => $project->id,
        'name' => 'New name',
    ]);
});

it('forbids a guest from updating a project', function () {
    $guest = User::factory()->create();
    $workspace = Workspace::factory()->create();
    $workspace->members()->attach($guest, ['role' => WorkspaceRole::Guest->value]);
    $project = Project::factory()->for($workspace)->create(['name' => 'Old name']);

    $response = $this->actingAs($guest)
        ->patch(route('projects.update', $project), ['name' => 'New name']);

    $response->assertForbidden();
    // The data has not changed: the rejection took effect.
    $this->assertDatabaseHas('projects', [
        'id' => $project->id,
        'name' => 'Old name',
    ]);
});

it('checks the policy in isolation (naive version)', function () {
    $guest = User::factory()->create();
    $workspace = Workspace::factory()->create();
    $workspace->members()->attach($guest, ['role' => WorkspaceRole::Guest->value]);
    $project = Project::factory()->for($workspace)->create();

    // Queries the rule directly, without going through the route: it stays green
    // even if the controller forgot to apply the authorization.
    expect($guest->can('update', $project))->toBeFalse();
});
