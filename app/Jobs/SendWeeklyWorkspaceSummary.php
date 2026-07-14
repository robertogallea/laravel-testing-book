<?php

namespace App\Jobs;

use App\Enums\TaskStatus;
use App\Models\Task;
use App\Models\Workspace;
use App\Services\WeeklySummaryReporter;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class SendWeeklyWorkspaceSummary implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function __construct(public Workspace $workspace)
    {
    }

    public function handle(WeeklySummaryReporter $reporter): void
    {
        $completedThisWeek = Task::query()
            ->whereHas('project', fn ($query) => $query->where('workspace_id', $this->workspace->id))
            ->where('status', TaskStatus::Completed)
            ->where('completed_at', '>=', now()->subWeek())
            ->count();

        $summary = [
            'workspace' => $this->workspace->name,
            'completed_tasks' => $completedThisWeek,
            'active_projects' => $this->workspace->projects()->whereNull('archived_at')->count(),
        ];

        $reporter->send($this->workspace, $summary);
    }
}
