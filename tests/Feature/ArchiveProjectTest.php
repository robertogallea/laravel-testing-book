<?php

use App\Actions\ArchiveProject;
use App\Actions\ArchiveProjectTasks;
use App\Enums\TaskStatus;
use App\Models\Project;
use App\Models\Task;
use App\Services\ActivityRecorder;
use App\Services\MemberNotifier;

it('archives the project and its tasks', function () {
    $project = Project::factory()->create();
    Task::factory()->for($project)->inProgress()->create();
    Task::factory()->for($project)->completed()->create();

    $notifier = Mockery::spy(MemberNotifier::class);
    $recorder = Mockery::spy(ActivityRecorder::class);

    (new ArchiveProject(new ArchiveProjectTasks, $notifier, $recorder))->handle($project);

    expect($project->fresh()->archived_at)->not->toBeNull();
    expect($project->tasks()->where('status', '!=', TaskStatus::Archived->value)->count())->toBe(0);
});

it('runs the steps in the correct order', function () {
    $project = Project::factory()->create();

    $archiveTasks = Mockery::mock(ArchiveProjectTasks::class);
    $notifier = Mockery::mock(MemberNotifier::class);
    $recorder = Mockery::mock(ActivityRecorder::class);

    $archiveTasks->shouldReceive('handle')->once()->globally()->ordered();
    $notifier->shouldReceive('notifyProjectArchived')->once()->globally()->ordered();
    $recorder->shouldReceive('recordProjectArchived')->once()->globally()->ordered();

    (new ArchiveProject($archiveTasks, $notifier, $recorder))->handle($project);
});
