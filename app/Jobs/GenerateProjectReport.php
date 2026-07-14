<?php

namespace App\Jobs;

use App\Enums\TaskStatus;
use App\Models\Project;
use App\Models\ProjectReport;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class GenerateProjectReport implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function __construct(public Project $project)
    {
        $this->onQueue('reports');
    }

    public function handle(): void
    {
        $tasks = $this->project->tasks();

        ProjectReport::create([
            'project_id' => $this->project->id,
            'total_tasks' => $tasks->count(),
            'completed_tasks' => $tasks->where('status', TaskStatus::Completed)->count(),
            'generated_at' => now(),
        ]);
    }
}
