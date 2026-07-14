<?php

namespace App\Actions;

use App\Enums\TaskStatus;
use App\Models\Project;

class ArchiveProjectTasks
{
    public function handle(Project $project): void
    {
        $project->tasks()->update(['status' => TaskStatus::Archived]);
    }
}
