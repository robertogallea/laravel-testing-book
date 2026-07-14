<?php

namespace App\Services;

use App\Models\Workspace;

interface SyncFailureNotifier
{
    public function notifySyncFailure(Workspace $workspace): void;
}
