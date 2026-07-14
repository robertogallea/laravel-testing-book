<?php

namespace App\Http\Controllers;

use App\Http\Requests\UpdateWorkspaceLogoRequest;
use App\Models\Workspace;
use Illuminate\Http\RedirectResponse;

class UpdateWorkspaceLogoController extends Controller
{
    public function __invoke(UpdateWorkspaceLogoRequest $request, Workspace $workspace): RedirectResponse
    {
        $path = $request->file('logo')->store('workspace-logos', 'public');

        $workspace->update(['logo_path' => $path]);

        return redirect('/')->with('status', 'Logo updated.');
    }
}
