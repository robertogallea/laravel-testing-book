<?php

use App\Enums\WorkspaceRole;

it('allows owners and members to update projects, but forbids guests', function () {
    expect(WorkspaceRole::Owner->canUpdateProjects())->toBeTrue()
        ->and(WorkspaceRole::Member->canUpdateProjects())->toBeTrue()
        ->and(WorkspaceRole::Guest->canUpdateProjects())->toBeFalse();
});
