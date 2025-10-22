<?php

namespace App\Contracts;

interface AuthServiceInterface
{
    public function getAuthorizationUrl(): string;
    public function handleCallback(string $code, string $referer): array;
    public function refreshTokenIfNeeded(): ?string;
    public function getAccessToken(): ?string;
    public function isAuthenticated(): bool;
    public function getBaseDomain(): ?string;
}
