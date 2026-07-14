<?php

use App\Jobs\GenerateProjectReport;
use App\Models\Project;
use App\Models\Task;

it('generates the project report with the expected counts when executed', function () {
    $project = Project::factory()->create();

    Task::factory()->for($project)->completed()->count(3)->create();
    Task::factory()->for($project)->inProgress()->count(2)->create();

    GenerateProjectReport::dispatchSync($project);

    $this->assertDatabaseHas('project_reports', [
        'project_id' => $project->id,
        'total_tasks' => 5,
        'completed_tasks' => 3,
    ]);
});
