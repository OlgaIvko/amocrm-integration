<?php

namespace App\Services;

use App\Contracts\AuthServiceInterface;
use App\Contracts\TokenStorageInterface;
use App\Exceptions\AuthException;
use AmoCRM\OAuth2\Client\Provider\AmoCRM;
use League\OAuth2\Client\Token\AccessToken;

class AuthService implements AuthServiceInterface
{
    private AmoCRM $provider;
    private TokenStorageInterface $tokenStorage;
    private ?string $baseDomain;

    public function __construct(
        array $config,
        TokenStorageInterface $tokenStorage
    ) {
        $this->provider = new AmoCRM([
            'clientId' => $config['client_id'],
            'clientSecret' => $config['client_secret'],
            'redirectUri' => $config['redirect_uri'],
        ]);
        
        $this->tokenStorage = $tokenStorage;
        $this->baseDomain = $config['base_domain'] ?? null;
    }

    public function getAuthorizationUrl(): string
    {
        return $this->provider->getAuthorizationUrl();
    }

    public function handleCallback(string $code, string $referer): array
    {
        try {
            $this->provider->setBaseDomain($referer);
            
            $accessToken = $this->provider->getAccessToken('authorization_code', [
                'code' => $code
            ]);

            $tokenData = $this->transformToken($accessToken, $referer);
            $this->tokenStorage->save($tokenData);

            $resourceOwner = $this->provider->getResourceOwner($accessToken);

            return [
                'token' => $tokenData,
                'user' => $resourceOwner->toArray()
            ];

        } catch (\Exception $e) {
            throw new AuthException('Authorization failed: ' . $e->getMessage());
        }
    }

    public function refreshTokenIfNeeded(): ?string
    {
        $tokenData = $this->tokenStorage->get();
        
        if (!$tokenData) {
            return null;
        }

        $accessToken = new AccessToken($tokenData);

        if ($accessToken->hasExpired()) {
            try {
                $newToken = $this->provider->getAccessToken('refresh_token', [
                    'refresh_token' => $accessToken->getRefreshToken()
                ]);

                $newTokenData = $this->transformToken($newToken, $tokenData['base_domain']);
                $this->tokenStorage->save($newTokenData);

                return $newTokenData['access_token'];

            } catch (\Exception $e) {
                throw new AuthException('Token refresh failed: ' . $e->getMessage());
            }
        }

        return $tokenData['access_token'];
    }

    public function getAccessToken(): ?string
    {
        return $this->refreshTokenIfNeeded();
    }

    public function isAuthenticated(): bool
    {
        try {
            return $this->getAccessToken() !== null;
        } catch (AuthException $e) {
            return false;
        }
    }

    private function transformToken(AccessToken $token, string $baseDomain): array
    {
        return [
            'access_token' => $token->getToken(),
            'refresh_token' => $token->getRefreshToken(),
            'expires' => $token->getExpires(),
            'base_domain' => $baseDomain,
        ];
    }

    public function getBaseDomain(): ?string
    {
        $tokenData = $this->tokenStorage->get();
        return $tokenData['base_domain'] ?? $this->baseDomain;
    }
}
