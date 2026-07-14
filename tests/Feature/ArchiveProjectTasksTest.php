<?php

use App\Actions\ArchiveProjectTasks;
use App\Enums\TaskStatus;
use App\Models\Project;
use App\Models\Task;

it('archives every task of the project', function () {
    $project = Project::factory()->create();
    Task::factory()->for($project)->create(['status' => TaskStatus::Draft]);
    Task::factory()->for($project)->inProgress()->create();
    Task::factory()->for($project)->completed()->create();

    (new ArchiveProjectTasks)->handle($project);

    $unarchivedCount = $project->tasks()
        ->where('status', '!=', TaskStatus::Archived->value)
        ->count();

    expect($unarchivedCount)->toBe(0);
    expect($project->tasks()->count())->toBe(3);
});
