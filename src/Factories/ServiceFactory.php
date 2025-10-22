<?php

namespace App\Factories;

use App\Contracts\AuthServiceInterface;
use App\Contracts\HttpClientInterface;
use App\Contracts\TokenStorageInterface;
use App\Http\GuzzleHttpClient;
use App\Services\AuthService;
use App\Services\FileTokenStorage;

class ServiceFactory
{
    private array $config;

    public function __construct(array $config)
    {
        $this->config = $config;
    }

    public function createHttpClient(): HttpClientInterface
    {
        return new GuzzleHttpClient($this->config['api'] ?? []);
    }

    public function createTokenStorage(): TokenStorageInterface
    {
        return new FileTokenStorage($this->config['storage']['token_path']);
    }

    public function createAuthService(): AuthServiceInterface
    {
        return new AuthService(
            $this->config['oauth'],
            $this->createTokenStorage()
        );
    }
}
