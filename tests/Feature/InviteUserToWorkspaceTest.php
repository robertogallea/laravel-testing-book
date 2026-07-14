<?php

use App\Actions\InviteUserToWorkspace;
use App\Enums\WorkspaceRole;
use App\Models\User;
use App\Models\Workspace;

it('adds the invited user to the workspace as a member', function () {
    $workspace = Workspace::factory()->create();
    $user = User::factory()->create();

    (new InviteUserToWorkspace)->handle($workspace, $user, WorkspaceRole::Member);

    $this->assertDatabaseHas('user_workspace', [
        'workspace_id' => $workspace->id,
        'user_id' => $user->id,
        'role' => WorkspaceRole::Member->value,
    ]);
    $this->assertDatabaseCount('user_workspace', 1);
});
