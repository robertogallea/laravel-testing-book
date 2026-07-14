<?php

namespace App\Services;

use App\Models\Workspace;

interface WeeklySummaryReporter
{
    /**
     * @param  array<string, mixed>  $summary
     */
    public function send(Workspace $workspace, array $summary): void;
}
