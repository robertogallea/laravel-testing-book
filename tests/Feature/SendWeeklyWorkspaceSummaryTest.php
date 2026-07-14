<?php

use App\Jobs\SendWeeklyWorkspaceSummary;
use App\Models\Project;
use App\Models\Task;
use App\Models\Workspace;
use App\Services\WeeklySummaryReporter;

it('aggregates only the tasks completed in the last week into the summary', function () {
    $workspace = Workspace::factory()->create();
    $project = Project::factory()->for($workspace)->create();

    Task::factory()->for($project)->completed()->count(3)->create();
    Task::factory()->for($project)->completed()->create(['completed_at' => now()->subMonth()]);
    Task::factory()->for($project)->inProgress()->create();

    $reporter = Mockery::spy(WeeklySummaryReporter::class);

    (new SendWeeklyWorkspaceSummary($workspace))->handle($reporter);

    $reporter->shouldHaveReceived('send')->withArgs(function (Workspace $ws, array $summary) use ($workspace) {
        return $ws->is($workspace)
            && $summary['completed_tasks'] === 3
            && $summary['active_projects'] === 1;
    });
});
