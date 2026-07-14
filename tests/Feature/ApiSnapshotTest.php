<?php

use App\Enums\TaskStatus;
use App\Enums\WorkspaceRole;
use App\Models\Project;
use App\Models\Task;
use App\Models\User;
use App\Models\Workspace;
use Illuminate\Support\Carbon;
use Laravel\Sanctum\Sanctum;

it('keeps the project tasks API response stable', function () {
    // Frozen clock and explicit data: the response is deterministic,
    // so the snapshot stays stable across runs.
    $this->travelTo(Carbon::create(2026, 1, 1, 12));

    $user = User::factory()->create();
    $workspace = Workspace::factory()->create(['name' => 'Acme']);
    $workspace->members()->attach($user, ['role' => WorkspaceRole::Member->value]);
    $project = Project::factory()->for($workspace)->create(['name' => 'Website']);
    Task::factory()->for($project)->create(['title' => 'Draft the content', 'status' => TaskStatus::Draft]);
    Task::factory()->for($project)->create(['title' => 'Review the design', 'status' => TaskStatus::InProgress]);

    Sanctum::actingAs($user);

    $response = $this->getJson(route('api.projects.tasks', $project));

    $response->assertOk();
    expect($response->json())->toMatchSnapshot();
});
