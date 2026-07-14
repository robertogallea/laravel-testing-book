<?php

namespace App\Services;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Http;

class WebhookNotifier
{
    /**
     * @param  array<string, mixed>  $payload
     */
    public function send(string $url, array $payload): bool
    {
        try {
            return Http::post($url, $payload)->successful();
        } catch (ConnectionException $e) {
            return false;
        }
    }
}
