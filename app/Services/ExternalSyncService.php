<?php

namespace App\Services;

use App\Models\Workspace;

interface ExternalSyncService
{
    public function sync(Workspace $workspace): void;
}
