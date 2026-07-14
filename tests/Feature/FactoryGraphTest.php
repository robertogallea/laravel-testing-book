<?php

use App\Enums\TaskStatus;
use App\Enums\WorkspaceRole;
use App\Models\Project;
use App\Models\Task;
use App\Models\User;
use App\Models\Workspace;
use Illuminate\Database\Eloquent\Factories\Sequence;

it('builds a complete workspace graph in one expression', function () {
    $workspace = Workspace::factory()
        ->hasAttached(User::factory(), ['role' => WorkspaceRole::Owner->value], 'members')
        ->hasAttached(User::factory()->count(3), ['role' => WorkspaceRole::Member->value], 'members')
        ->has(Project::factory()->count(2))
        ->create();

    expect($workspace->members()->count())->toBe(4);
    expect($workspace->members()->wherePivot('role', WorkspaceRole::Owner->value)->count())->toBe(1);
    expect($workspace->members()->wherePivot('role', WorkspaceRole::Member->value)->count())->toBe(3);
    expect($workspace->projects()->count())->toBe(2);
});

it('creates a redundant parent per child when the chain is not shared', function () {
    // Naive: each task re-resolves its own Project -> Workspace chain.
    Task::factory()->count(3)->create();

    expect(Task::count())->toBe(3);
    expect(Project::count())->toBe(3);
    expect(Workspace::count())->toBe(3);
});

it('shares a single parent chain with has()', function () {
    // Correct: a single workspace, a single project, three tasks.
    $project = Project::factory()
        ->has(Task::factory()->count(3))
        ->create();

    expect(Task::count())->toBe(3);
    expect(Project::count())->toBe(1);
    expect(Workspace::count())->toBe(1);
    expect($project->tasks()->count())->toBe(3);
});

it('attaches children to an existing parent with for()', function () {
    $project = Project::factory()->create();
    Task::factory()->count(3)->for($project)->create();

    expect(Workspace::count())->toBe(1);
    expect(Project::count())->toBe(1);
    expect($project->tasks()->count())->toBe(3);
});

it('varies task states in one project with a sequence', function () {
    $project = Project::factory()->create();

    Task::factory()
        ->count(3)
        ->for($project)
        ->sequence(
            ['status' => TaskStatus::Draft],
            ['status' => TaskStatus::InProgress],
            ['status' => TaskStatus::Completed],
        )
        ->create();

    expect($project->tasks()->where('status', TaskStatus::Draft)->count())->toBe(1);
    expect($project->tasks()->where('status', TaskStatus::InProgress)->count())->toBe(1);
    expect($project->tasks()->where('status', TaskStatus::Completed)->count())->toBe(1);
    expect(Workspace::count())->toBe(1);
});

it('cycles sequence values when count exceeds them', function () {
    $project = Project::factory()->create();

    Task::factory()
        ->count(6)
        ->for($project)
        ->sequence(
            ['status' => TaskStatus::Draft],
            ['status' => TaskStatus::InProgress],
        )
        ->create();

    expect($project->tasks()->where('status', TaskStatus::Draft)->count())->toBe(3);
    expect($project->tasks()->where('status', TaskStatus::InProgress)->count())->toBe(3);
});

it('uses the sequence index in a closure', function () {
    $project = Project::factory()->create();

    Task::factory()
        ->count(3)
        ->for($project)
        ->sequence(fn (Sequence $sequence) => [
            'title' => 'Task '.($sequence->index + 1),
        ])
        ->create();

    expect($project->tasks()->pluck('title')->all())
        ->toBe(['Task 1', 'Task 2', 'Task 3']);
});

it('varies pivot role with a sequence in hasAttached', function () {
    $workspace = Workspace::factory()
        ->hasAttached(
            User::factory()->count(3),
            new Sequence(
                ['role' => WorkspaceRole::Owner->value],
                ['role' => WorkspaceRole::Member->value],
                ['role' => WorkspaceRole::Guest->value],
            ),
            'members'
        )
        ->create();

    expect($workspace->members()->wherePivot('role', WorkspaceRole::Owner->value)->count())->toBe(1);
    expect($workspace->members()->wherePivot('role', WorkspaceRole::Member->value)->count())->toBe(1);
    expect($workspace->members()->wherePivot('role', WorkspaceRole::Guest->value)->count())->toBe(1);
});
