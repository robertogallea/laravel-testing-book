<?php

namespace App\Http\Middleware;

use App\Models\Workspace;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureWorkspaceMember
{
    public function handle(Request $request, Closure $next): Response
    {
        $workspace = $request->route('workspace');

        abort_unless(
            $workspace instanceof Workspace
                && $request->user()?->belongsToWorkspace($workspace),
            403,
        );

        return $next($request);
    }
}
