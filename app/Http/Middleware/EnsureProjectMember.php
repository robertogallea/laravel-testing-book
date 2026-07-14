<?php

namespace App\Http\Middleware;

use App\Models\Project;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureProjectMember
{
    public function handle(Request $request, Closure $next): Response
    {
        $project = $request->route('project');

        abort_unless(
            $project instanceof Project
                && $request->user()?->belongsToWorkspace($project->workspace_id),
            403,
        );

        return $next($request);
    }
}
