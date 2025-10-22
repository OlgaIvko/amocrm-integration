<?php

namespace App;

use App\Contracts\AuthServiceInterface;
use App\Contracts\HttpClientInterface;
use App\Factories\ServiceFactory;
use App\Repositories\ContactRepository;
use App\Repositories\LeadRepository;

class Application
{
    private ServiceFactory $factory;
    private ?HttpClientInterface $httpClient = null;
    private ?AuthServiceInterface $authService = null;
    private ?ContactRepository $contactRepository = null;
    private ?LeadRepository $leadRepository = null;

    public function __construct(array $config)
    {
        $this->factory = new ServiceFactory($config);
    }

    public function getAuthService(): AuthServiceInterface
    {
        if (!$this->authService) {
            $this->authService = $this->factory->createAuthService();
        }

        return $this->authService;
    }

    public function getHttpClient(): HttpClientInterface
    {
        if (!$this->httpClient) {
            $this->httpClient = $this->factory->createHttpClient();

            // Устанавливаем токен и домен для HTTP клиента
            $authService = $this->getAuthService();
            if ($authService->isAuthenticated()) {
                $this->httpClient->setAccessToken($authService->getAccessToken());
                $this->httpClient->setBaseDomain($authService->getBaseDomain());
            }
        }

        return $this->httpClient;
    }

    public function getContactRepository(): ContactRepository
    {
        if (!$this->contactRepository) {
            $this->contactRepository = new ContactRepository($this->getHttpClient());
        }

        return $this->contactRepository;
    }

    public function getLeadRepository(): LeadRepository
    {
        if (!$this->leadRepository) {
            $this->leadRepository = new LeadRepository($this->getHttpClient());
        }

        return $this->leadRepository;
    }

    public function isAuthenticated(): bool
    {
        return $this->getAuthService()->isAuthenticated();
    }
}
