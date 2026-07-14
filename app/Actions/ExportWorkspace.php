<?php

namespace App\Actions;

use App\Jobs\DeliverWorkspaceExport;
use App\Jobs\ExportWorkspaceData;
use App\Models\Workspace;
use Illuminate\Support\Facades\Bus;

class ExportWorkspace
{
    public function handle(Workspace $workspace): void
    {
        Bus::chain([
            new ExportWorkspaceData($workspace),
            new DeliverWorkspaceExport($workspace),
        ])->dispatch();
    }
}
