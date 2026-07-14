<?php

namespace App\Actions;

use App\Exceptions\PaymentFailedException;
use App\Models\Workspace;
use App\Services\PaymentGateway;

class ActivateSubscription
{
    public function __construct(private PaymentGateway $gateway)
    {
    }

    public function handle(Workspace $workspace, int $amount): void
    {
        if (! $this->gateway->charge($workspace, $amount)) {
            throw new PaymentFailedException();
        }

        $workspace->subscribed_at = now();
        $workspace->save();
    }
}
