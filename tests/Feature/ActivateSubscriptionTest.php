<?php

use App\Actions\ActivateSubscription;
use App\Exceptions\PaymentFailedException;
use App\Models\Workspace;
use App\Services\PaymentGateway;

it('activates the subscription when the payment succeeds', function () {
    $workspace = Workspace::factory()->create();

    $gateway = Mockery::mock(PaymentGateway::class);
    $gateway->shouldReceive('charge')->once()->andReturnTrue();

    (new ActivateSubscription($gateway))->handle($workspace, 4900);

    expect($workspace->fresh()->subscribed_at)->not->toBeNull();
});

it('does not activate the subscription when the payment fails', function () {
    $workspace = Workspace::factory()->create();

    $gateway = Mockery::mock(PaymentGateway::class);
    $gateway->shouldReceive('charge')->once()->andReturnFalse();

    expect(fn () => (new ActivateSubscription($gateway))->handle($workspace, 4900))
        ->toThrow(PaymentFailedException::class);

    expect($workspace->fresh()->subscribed_at)->toBeNull();
});

it('charges the payment to the correct workspace', function () {
    $workspace = Workspace::factory()->create();

    $gateway = Mockery::spy(PaymentGateway::class);
    $gateway->allows('charge')->andReturnTrue();

    (new ActivateSubscription($gateway))->handle($workspace, 4900);

    $gateway->shouldHaveReceived('charge')->with($workspace, 4900);
});
