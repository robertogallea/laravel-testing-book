<?php

namespace App\Actions;

use App\Models\Project;
use App\Services\ActivityRecorder;
use App\Services\MemberNotifier;

class ArchiveProject
{
    public function __construct(
        private ArchiveProjectTasks $archiveTasks,
        private MemberNotifier $notifier,
        private ActivityRecorder $recorder,
    ) {
    }

    public function handle(Project $project): void
    {
        $this->archiveTasks->handle($project);

        $project->archived_at = now();
        $project->save();

        $this->notifier->notifyProjectArchived($project);
        $this->recorder->recordProjectArchived($project);
    }
}
