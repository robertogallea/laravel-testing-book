<?php

namespace App\Enums;

enum WorkspaceRole: string
{
    case Owner = 'owner';
    case Member = 'member';
    case Guest = 'guest';

    /**
     * Whether a user with this role may update a project of the workspace.
     */
    public function canUpdateProjects(): bool
    {
        return match ($this) {
            self::Owner, self::Member => true,
            self::Guest => false,
        };
    }
}
