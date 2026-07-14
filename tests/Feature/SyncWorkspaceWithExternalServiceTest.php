<?php

use App\Jobs\SyncWorkspaceWithExternalService;
use App\Models\Workspace;
use App\Services\ExternalSyncService;
use App\Services\SyncFailureNotifier;
use Illuminate\Http\Client\ConnectionException;

it('propagates the exception when the external service times out', function () {
    $workspace = Workspace::factory()->create();

    $service = Mockery::mock(ExternalSyncService::class);
    $service->shouldReceive('sync')->andThrow(new ConnectionException('Connection timed out'));

    expect(fn () => (new SyncWorkspaceWithExternalService($workspace))->handle($service))
        ->toThrow(ConnectionException::class);
});

it('notifies the workspace administrator when the job permanently fails', function () {
    $workspace = Workspace::factory()->create();

    $notifier = Mockery::spy(SyncFailureNotifier::class);
    $this->app->instance(SyncFailureNotifier::class, $notifier);

    (new SyncWorkspaceWithExternalService($workspace))
        ->failed(new ConnectionException('Connection timed out'));

    $notifier->shouldHaveReceived('notifySyncFailure')
        ->with(Mockery::on(fn (Workspace $ws) => $ws->is($workspace)));
});

it('does not exceed the configured maximum number of attempts', function () {
    $workspace = Workspace::factory()->create();

    expect((new SyncWorkspaceWithExternalService($workspace))->tries)->toBe(3);
});
