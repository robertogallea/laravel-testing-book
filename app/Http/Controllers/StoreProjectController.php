<?php

namespace App\Http\Controllers;

use App\Models\Workspace;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class StoreProjectController extends Controller
{
    public function __invoke(Request $request, Workspace $workspace): RedirectResponse
    {
        $project = $workspace->projects()->create([
            'name' => $request->input('name'),
        ]);

        return redirect()
            ->route('projects.show', $project)
            ->with('status', 'Project created.');
    }
}
