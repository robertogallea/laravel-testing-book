<?php

namespace App\Services;

use App\Models\Project;

interface MemberNotifier
{
    public function notifyProjectArchived(Project $project): void;
}
