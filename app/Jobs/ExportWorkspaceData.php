<?php

namespace App\Jobs;

use App\Models\Workspace;
use Illuminate\Bus\Batchable;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class ExportWorkspaceData implements ShouldQueue
{
    use Batchable, Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function __construct(public Workspace $workspace)
    {
    }

    public function handle(): void
    {
        // The actual export of the workspace data.
        // A job's internal behavior is tested as shown in section 6.2.
    }
}
