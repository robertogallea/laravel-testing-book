<?php

use App\Enums\TaskStatus;
use App\Enums\WorkspaceRole;
use App\Models\Project;
use App\Models\Task;
use App\Models\User;
use App\Models\Workspace;
use Laravel\Sanctum\Sanctum;

it('returns the project tasks as structured JSON', function () {
    $user = User::factory()->create();
    $workspace = Workspace::factory()->create();
    $workspace->members()->attach($user, ['role' => WorkspaceRole::Member->value]);
    $project = Project::factory()->for($workspace)->create();
    Task::factory()->for($project)->create(['title' => 'Write the report']);
    Task::factory()->for($project)->count(2)->create();

    Sanctum::actingAs($user);

    $response = $this->getJson(route('api.projects.tasks', $project));

    $response->assertOk();
    $response->assertJsonCount(3);
    $response->assertJsonStructure([
        '*' => ['id', 'title', 'status'],
    ]);
    $response->assertJsonPath('0.title', 'Write the report');
    $response->assertJsonFragment(['status' => TaskStatus::Draft->value]);
});

it('shows the project page with its tasks', function () {
    $user = User::factory()->create();
    $workspace = Workspace::factory()->create();
    $workspace->members()->attach($user, ['role' => WorkspaceRole::Member->value]);
    $project = Project::factory()->for($workspace)->create(['name' => 'Website launch']);
    Task::factory()->for($project)->create(['title' => 'Write the content']);

    $response = $this->actingAs($user)
        ->get(route('projects.show', $project));

    $response->assertOk();
    $response->assertSee('Website launch');
    $response->assertSee('Write the content');
});

it('redirects with a flash message after creating a project', function () {
    $user = User::factory()->create();
    $workspace = Workspace::factory()->create();
    $workspace->members()->attach($user, ['role' => WorkspaceRole::Owner->value]);

    $response = $this->actingAs($user)
        ->post(route('projects.store', $workspace), ['name' => 'New project']);

    $project = $workspace->projects()->firstOrFail();

    $response->assertRedirect(route('projects.show', $project));
    $response->assertSessionHas('status', 'Project created.');
});

it('creates the project in the database and confirms it in the response', function () {
    $user = User::factory()->create();
    $workspace = Workspace::factory()->create();
    $workspace->members()->attach($user, ['role' => WorkspaceRole::Owner->value]);

    $response = $this->actingAs($user)
        ->post(route('projects.store', $workspace), ['name' => 'New project']);

    // What the user sees: a redirect with a confirmation message.
    $response->assertSessionHas('status', 'Project created.');

    // What really happened: the project now exists in the data.
    $this->assertDatabaseHas('projects', [
        'name' => 'New project',
        'workspace_id' => $workspace->id,
    ]);
});
