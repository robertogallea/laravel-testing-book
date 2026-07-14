<?php

use App\Actions\InviteUserToWorkspace;
use App\Enums\WorkspaceRole;
use App\Mail\WorkspaceInvitationMail;
use App\Models\User;
use App\Models\Workspace;
use Illuminate\Support\Facades\Mail;

it('sends the invitation mail to the new member with the expected data', function () {
    Mail::fake();

    $workspace = Workspace::factory()->create();
    $user = User::factory()->create();

    (new InviteUserToWorkspace)->handle($workspace, $user, WorkspaceRole::Member);

    Mail::assertSent(WorkspaceInvitationMail::class, function ($mail) use ($user, $workspace) {
        return $mail->hasTo($user->email)
            && $mail->workspace->is($workspace)
            && $mail->role === WorkspaceRole::Member;
    });
});

it('does not send a new mail when the user is already a member of the workspace', function () {
    Mail::fake();

    $workspace = Workspace::factory()->create();
    $user = User::factory()->create();
    $workspace->members()->attach($user, ['role' => WorkspaceRole::Member->value]);

    (new InviteUserToWorkspace)->handle($workspace, $user, WorkspaceRole::Member);

    Mail::assertNotSent(WorkspaceInvitationMail::class);
});
