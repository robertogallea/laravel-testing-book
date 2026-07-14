<?php

namespace App\Services;

use Throwable;

interface ExportReporter
{
    public function allExportsCompleted(): void;

    public function exportFailed(Throwable $exception): void;

    public function exportBatchFinished(int $failedJobs, int $totalJobs): void;
}
