<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Project;
use Illuminate\Http\JsonResponse;

class ShowProjectController extends Controller
{
    public function __invoke(Project $project): JsonResponse
    {
        return response()->json($project->load('tasks'));
    }
}
