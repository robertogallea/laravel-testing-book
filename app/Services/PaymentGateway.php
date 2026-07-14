<?php

namespace App\Services;

use App\Models\Workspace;

interface PaymentGateway
{
    public function charge(Workspace $workspace, int $amount): bool;
}
