<?php

use App\Jobs\SyncWorkspaceWithExternalService;
use App\Models\Workspace;

it('ignores a second attempt while the first is still running', function () {
    $workspace = Workspace::factory()->create();
    $job = new SyncWorkspaceWithExternalService($workspace);
    $middleware = $job->middleware()[0];

    $secondExecuted = false;

    $middleware->handle($job, function () use ($middleware, $job, &$secondExecuted) {
        // We are inside the first run: the lock is held.
        $middleware->handle($job, function () use (&$secondExecuted) {
            $secondExecuted = true;
        });
    });

    expect($secondExecuted)->toBeFalse();
});

it('does not block the synchronization of different workspaces', function () {
    $jobA = new SyncWorkspaceWithExternalService(Workspace::factory()->create());
    $jobB = new SyncWorkspaceWithExternalService(Workspace::factory()->create());

    $secondExecuted = false;

    $jobA->middleware()[0]->handle($jobA, function () use ($jobB, &$secondExecuted) {
        // Workspace A's synchronization is in progress: its lock is held.
        $jobB->middleware()[0]->handle($jobB, function () use (&$secondExecuted) {
            $secondExecuted = true;
        });
    });

    expect($secondExecuted)->toBeTrue();
});
