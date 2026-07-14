<?php

use App\Models\Project;
use App\Services\WebhookNotifier;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Http;

it('notifies the webhook and reports success when the service responds correctly', function () {
    Http::fake([
        'hooks.example.com/projects' => Http::response(['status' => 'received'], 200),
        'hooks.example.com/*' => Http::response([], 404),
    ]);

    $project = Project::factory()->create();
    $endpoint = 'https://hooks.example.com/projects';

    $result = (new WebhookNotifier)->send($endpoint, [
        'event' => 'project.archived',
        'project_id' => $project->id,
    ]);

    expect($result)->toBeTrue();

    Http::assertSent(function ($request) use ($endpoint, $project) {
        return $request->url() === $endpoint
            && $request['project_id'] === $project->id;
    });
});

it('reports failure when the service responds with an error code', function () {
    $endpoint = 'https://hooks.example.com/projects';

    Http::fake([
        $endpoint => Http::response([], 500),
    ]);

    $project = Project::factory()->create();

    $result = (new WebhookNotifier)->send($endpoint, [
        'event' => 'project.archived',
        'project_id' => $project->id,
    ]);

    expect($result)->toBeFalse();
});

it('reports failure when the connection times out', function () {
    Http::fake(fn () => throw new ConnectionException('Connection timed out'));

    $project = Project::factory()->create();

    $result = (new WebhookNotifier)->send('https://hooks.example.com/projects', [
        'event' => 'project.archived',
        'project_id' => $project->id,
    ]);

    expect($result)->toBeFalse();
});
