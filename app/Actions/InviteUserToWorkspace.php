<?php

namespace App\Actions;

use App\Enums\WorkspaceRole;
use App\Models\User;
use App\Models\Workspace;

class InviteUserToWorkspace
{
    public function handle(Workspace $workspace, User $user, WorkspaceRole $role): void
    {
        $workspace->members()->attach($user, ['role' => $role->value]);
    }
}
