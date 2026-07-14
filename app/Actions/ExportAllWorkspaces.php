<?php

namespace App\Actions;

use App\Jobs\ExportWorkspaceData;
use App\Models\Workspace;
use App\Services\ExportReporter;
use Illuminate\Bus\Batch;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Bus;
use Throwable;

class ExportAllWorkspaces
{
    public function __construct(private ExportReporter $reporter)
    {
    }

    /**
     * @param  Collection<int, Workspace>  $workspaces
     */
    public function handle(Collection $workspaces): void
    {
        $reporter = $this->reporter;

        Bus::batch($workspaces->map(fn (Workspace $workspace) => new ExportWorkspaceData($workspace)))
            ->name('export-workspaces')
            ->allowFailures()
            ->then(fn (Batch $batch) => $reporter->allExportsCompleted())
            ->catch(fn (Batch $batch, Throwable $exception) => $reporter->exportFailed($exception))
            ->finally(fn (Batch $batch) => $reporter->exportBatchFinished($batch->failedJobs, $batch->totalJobs))
            ->dispatch();
    }
}
