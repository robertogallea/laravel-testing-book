<?php

namespace App\Policies;

use App\Enums\WorkspaceRole;
use App\Models\Project;
use App\Models\User;

class ProjectPolicy
{
    public function update(User $user, Project $project): bool
    {
        return in_array($user->roleIn($project->workspace_id), [
            WorkspaceRole::Owner,
            WorkspaceRole::Member,
        ], true);
    }
}
