<?php

use App\Actions\QueueProjectReport;
use App\Jobs\GenerateProjectReport;
use App\Models\Project;
use Illuminate\Support\Facades\Queue;

it('queues the report generation on the reports queue with the expected parameters', function () {
    Queue::fake();

    $project = Project::factory()->create();

    (new QueueProjectReport)->handle($project);

    Queue::assertPushed(GenerateProjectReport::class, fn ($job) => $job->project->is($project));
    Queue::assertPushedOn('reports', GenerateProjectReport::class);
});

it('does not queue the report for an archived project', function () {
    Queue::fake();

    $project = Project::factory()->create();
    $project->archived_at = now();
    $project->save();

    (new QueueProjectReport)->handle($project);

    Queue::assertNotPushed(GenerateProjectReport::class);
});
