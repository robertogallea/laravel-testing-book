<?php

namespace App\Jobs;

use App\Models\Workspace;
use App\Services\ExternalSyncService;
use App\Services\SyncFailureNotifier;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\Middleware\WithoutOverlapping;
use Illuminate\Queue\SerializesModels;
use Throwable;

class SyncWorkspaceWithExternalService implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries = 3;

    public function __construct(public Workspace $workspace)
    {
    }

    /**
     * @return array<int, object>
     */
    public function middleware(): array
    {
        return [(new WithoutOverlapping($this->workspace->id))->dontRelease()];
    }

    public function handle(ExternalSyncService $service): void
    {
        $service->sync($this->workspace);
    }

    public function failed(Throwable $exception): void
    {
        app(SyncFailureNotifier::class)->notifySyncFailure($this->workspace);
    }
}
