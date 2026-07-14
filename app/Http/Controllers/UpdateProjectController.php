<?php

namespace App\Http\Controllers;

use App\Models\Project;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class UpdateProjectController extends Controller
{
    public function __invoke(Request $request, Project $project): RedirectResponse
    {
        Gate::authorize('update', $project);

        $project->update(['name' => $request->input('name')]);

        return redirect()
            ->route('projects.show', $project)
            ->with('status', 'Project updated.');
    }
}
