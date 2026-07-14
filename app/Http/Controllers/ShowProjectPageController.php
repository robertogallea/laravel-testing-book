<?php

namespace App\Http\Controllers;

use App\Models\Project;
use Illuminate\Contracts\View\View;

class ShowProjectPageController extends Controller
{
    public function __invoke(Project $project): View
    {
        return view('projects.show', [
            'project' => $project->load('tasks'),
        ]);
    }
}
