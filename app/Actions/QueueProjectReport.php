<?php

namespace App\Actions;

use App\Jobs\GenerateProjectReport;
use App\Models\Project;

class QueueProjectReport
{
    public function handle(Project $project): void
    {
        if ($project->archived_at !== null) {
            return;
        }

        GenerateProjectReport::dispatch($project);
    }
}
