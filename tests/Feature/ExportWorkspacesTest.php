<?php

use App\Actions\ExportAllWorkspaces;
use App\Actions\ExportWorkspace;
use App\Jobs\DeliverWorkspaceExport;
use App\Jobs\ExportWorkspaceData;
use App\Models\Workspace;
use App\Services\ExportReporter;
use Illuminate\Bus\Batch;
use Illuminate\Bus\PendingBatch;
use Illuminate\Support\Facades\Bus;

it('queues the export chain in the correct sequence', function () {
    Bus::fake();

    $workspace = Workspace::factory()->create();

    (new ExportWorkspace)->handle($workspace);

    Bus::assertChained([
        ExportWorkspaceData::class,
        DeliverWorkspaceExport::class,
    ]);
});

it('queues a batch with one export job per workspace', function () {
    Bus::fake();

    $workspaces = Workspace::factory()->count(3)->create();

    (new ExportAllWorkspaces(Mockery::spy(ExportReporter::class)))->handle($workspaces);

    Bus::assertBatched(fn (PendingBatch $batch) => $batch->name === 'export-workspaces'
        && $batch->jobs->count() === 3);
});

it('runs the completion and finally callbacks when every export succeeds', function () {
    Bus::fake();

    $reporter = Mockery::spy(ExportReporter::class);
    $workspaces = Workspace::factory()->count(3)->create();

    (new ExportAllWorkspaces($reporter))->handle($workspaces);

    $pending = Bus::batched(fn (PendingBatch $batch) => $batch->name === 'export-workspaces')->first();

    $batch = Mockery::mock(Batch::class);
    $batch->totalJobs = 3;
    $batch->failedJobs = 0;

    foreach ($pending->thenCallbacks() as $callback) {
        $callback($batch);
    }
    foreach ($pending->finallyCallbacks() as $callback) {
        $callback($batch);
    }

    $reporter->shouldHaveReceived('allExportsCompleted');
    $reporter->shouldHaveReceived('exportBatchFinished')->with(0, 3);
});

it('detects a partial batch failure when only some exports fail', function () {
    Bus::fake();

    $reporter = Mockery::spy(ExportReporter::class);
    $workspaces = Workspace::factory()->count(3)->create();

    (new ExportAllWorkspaces($reporter))->handle($workspaces);

    $pending = Bus::batched(fn (PendingBatch $batch) => $batch->name === 'export-workspaces')->first();

    $batch = Mockery::mock(Batch::class);
    $batch->totalJobs = 3;
    $batch->failedJobs = 1;

    foreach ($pending->catchCallbacks() as $callback) {
        $callback($batch, new RuntimeException('export failed'));
    }
    foreach ($pending->finallyCallbacks() as $callback) {
        $callback($batch);
    }

    $reporter->shouldHaveReceived('exportFailed');
    $reporter->shouldHaveReceived('exportBatchFinished')->with(1, 3);
    $reporter->shouldNotHaveReceived('allExportsCompleted');
});
