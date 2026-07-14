<?php

use App\Enums\WorkspaceRole;
use App\Models\Project;
use App\Models\Task;
use App\Models\User;
use App\Models\Workspace;
use Laravel\Sanctum\Sanctum;

it('blocks an unauthenticated request to a protected web route', function () {
    $task = Task::factory()->inProgress()->create();

    // No authenticated user: the middleware must stop the request.
    $response = $this->patch(route('tasks.complete', $task));

    $response->assertRedirect('/login');
});

it('blocks an unauthenticated request to a protected api route', function () {
    $project = Project::factory()->create();

    $response = $this->getJson(route('api.projects.show', $project));

    $response->assertUnauthorized();
});

it('allows access to a public route without authentication', function () {
    // The home page does not require authentication.
    $response = $this->get('/');

    $response->assertOk();
});

it('authenticates a user on the web guard with actingAs', function () {
    $user = User::factory()->create();
    $workspace = Workspace::factory()->create();
    $workspace->members()->attach($user, ['role' => WorkspaceRole::Member->value]);
    $project = Project::factory()->for($workspace)->create();
    $task = Task::factory()->for($project)->inProgress()->create();

    $response = $this->actingAs($user)
        ->patch(route('tasks.complete', $task));

    $response->assertOk();
});

it('authenticates a user via an API token with Sanctum', function () {
    $user = User::factory()->create();
    $workspace = Workspace::factory()->create();
    $workspace->members()->attach($user, ['role' => WorkspaceRole::Member->value]);
    $project = Project::factory()->for($workspace)->create();

    // Same user identity, but authenticated as if it came from an API client.
    Sanctum::actingAs($user);

    $response = $this->getJson(route('api.projects.show', $project));

    $response->assertOk();
});

it('authenticates a workspace owner', function () {
    $user = User::factory()->create();
    $workspace = Workspace::factory()->create();
    $workspace->members()->attach($user, ['role' => WorkspaceRole::Owner->value]);
    $project = Project::factory()->for($workspace)->create();
    $task = Task::factory()->for($project)->inProgress()->create();

    $response = $this->actingAs($user)
        ->patch(route('tasks.complete', $task));

    $response->assertOk();
});

it('authenticates a workspace member', function () {
    $user = User::factory()->create();
    $workspace = Workspace::factory()->create();
    $workspace->members()->attach($user, ['role' => WorkspaceRole::Member->value]);
    $project = Project::factory()->for($workspace)->create();
    $task = Task::factory()->for($project)->inProgress()->create();

    $response = $this->actingAs($user)
        ->patch(route('tasks.complete', $task));

    $response->assertOk();
});

it('authenticates a workspace guest', function () {
    $user = User::factory()->create();
    $workspace = Workspace::factory()->create();
    $workspace->members()->attach($user, ['role' => WorkspaceRole::Guest->value]);
    $project = Project::factory()->for($workspace)->create();
    $task = Task::factory()->for($project)->inProgress()->create();

    $response = $this->actingAs($user)
        ->patch(route('tasks.complete', $task));

    $response->assertOk();
});
