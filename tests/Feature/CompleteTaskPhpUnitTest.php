<?php

namespace Tests\Feature;

use App\Enums\TaskStatus;
use App\Enums\WorkspaceRole;
use App\Models\Project;
use App\Models\Task;
use App\Models\User;
use App\Models\Workspace;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CompleteTaskPhpUnitTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_marks_a_task_as_completed(): void
    {
        $user = User::factory()->create();
        $workspace = Workspace::factory()->create();
        $workspace->members()->attach($user, ['role' => WorkspaceRole::Member->value]);
        $project = Project::factory()->for($workspace)->create();
        $task = Task::factory()->for($project)->inProgress()->create();

        $response = $this->actingAs($user)
            ->patch(route('tasks.complete', $task));

        $response->assertOk();
        $this->assertSame(TaskStatus::Completed, $task->fresh()->status);
    }
}
