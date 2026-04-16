<?php

namespace App\Services;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\Factory;
use Illuminate\Http\Client\PendingRequest;
use Illuminate\Http\Client\RequestException;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;

class AuthService
{
    private Factory|PendingRequest $client;

    public function __construct()
    {
        $this->client = Http::withHeaders([
            'Accept' => 'application/json',
        ])
            ->baseUrl(config('services.auth.url'));
    }

    public function getUser(string $token, int $ttl = 60): ?array
    {
        return Cache::remember(
            'auth_user_' . md5($token),
            $ttl,
            fn() => $this->validate($token),
        );
    }

    public function validate(string $token): ?array
    {
        return rescue(
        /**
         * @throws RequestException
         * @throws ConnectionException
         */
            fn(): array => $this->client->withToken($token)->get('/api/user')->throw()->json('data'),
        );
    }
}
