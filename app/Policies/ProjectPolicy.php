<?php

namespace App\Policies;

use App\Models\Project;
use App\Models\User;

class ProjectPolicy
{
    public function update(User $user, Project $project): bool
    {
        return $user->roleIn($project->workspace_id)?->canUpdateProjects() ?? false;
    }
}
