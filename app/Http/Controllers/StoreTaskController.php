<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreTaskRequest;
use App\Models\Project;
use Illuminate\Http\RedirectResponse;

class StoreTaskController extends Controller
{
    public function __invoke(StoreTaskRequest $request, Project $project): RedirectResponse
    {
        $project->tasks()->create($request->validated());

        return redirect()
            ->route('projects.show', $project)
            ->with('status', 'Task created.');
    }
}
