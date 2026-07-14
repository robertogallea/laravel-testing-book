<?php

namespace App\Services;

use App\Models\Project;

interface ActivityRecorder
{
    public function recordProjectArchived(Project $project): void;
}
