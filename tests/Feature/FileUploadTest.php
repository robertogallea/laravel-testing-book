<?php

use App\Enums\WorkspaceRole;
use App\Models\User;
use App\Models\Workspace;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

it('stores a valid workspace logo', function () {
    Storage::fake('public');

    $user = User::factory()->create();
    $workspace = Workspace::factory()->create();
    $workspace->members()->attach($user, ['role' => WorkspaceRole::Member->value]);

    $file = UploadedFile::fake()->image('logo.png');

    $response = $this->actingAs($user)
        ->post(route('workspaces.logo', $workspace), ['logo' => $file]);

    $response->assertRedirect('/');

    $workspace->refresh();
    expect($workspace->logo_path)->not->toBeNull();
    Storage::disk('public')->assertExists($workspace->logo_path);
});

it('rejects a logo that is not an image', function () {
    Storage::fake('public');

    $user = User::factory()->create();
    $workspace = Workspace::factory()->create();
    $workspace->members()->attach($user, ['role' => WorkspaceRole::Member->value]);

    $file = UploadedFile::fake()->create('document.pdf', 100, 'application/pdf');

    $response = $this->actingAs($user)
        ->post(route('workspaces.logo', $workspace), ['logo' => $file]);

    $response->assertInvalid(['logo']);
    expect($workspace->fresh()->logo_path)->toBeNull();
});

it('rejects a logo that is too large', function () {
    Storage::fake('public');

    $user = User::factory()->create();
    $workspace = Workspace::factory()->create();
    $workspace->members()->attach($user, ['role' => WorkspaceRole::Member->value]);

    // 2 MB: above the 1 MB limit (max:1024 KB).
    $file = UploadedFile::fake()->image('huge.png')->size(2048);

    $response = $this->actingAs($user)
        ->post(route('workspaces.logo', $workspace), ['logo' => $file]);

    $response->assertInvalid(['logo']);
});
