<?php

namespace App\Actions;

use App\Enums\WorkspaceRole;
use App\Mail\WorkspaceInvitationMail;
use App\Models\User;
use App\Models\Workspace;
use Illuminate\Support\Facades\Mail;

class InviteUserToWorkspace
{
    public function handle(Workspace $workspace, User $user, WorkspaceRole $role): void
    {
        if ($workspace->members()->whereKey($user->id)->exists()) {
            return;
        }

        $workspace->members()->attach($user, ['role' => $role->value]);

        Mail::to($user)->send(new WorkspaceInvitationMail($workspace, $role));
    }
}
