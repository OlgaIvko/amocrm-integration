<?php

namespace App\Repositories;

use App\Contracts\HttpClientInterface;
use App\Contracts\RepositoryInterface;
use App\Exceptions\EntityNotFoundException;
use App\Exceptions\HttpException;

abstract class BaseRepository implements RepositoryInterface
{
    protected string $endpoint;

    public function __construct(
        protected HttpClientInterface $httpClient
    ) {}

    public function create(array $data): array
    {
        try {
            $response = $this->httpClient->post($this->endpoint, $data);

            return $response['_embedded'][$this->getEmbeddedKey()][0] ?? $response;
        } catch (HttpException $e) {
            throw new \RuntimeException(
                "Failed to create {$this->getEntityName()}: {$e->getMessage()}",
                0,
                $e
            );
        }
    }

    public function find(int $id): ?array
    {
        try {
            return $this->httpClient->get("{$this->endpoint}/{$id}");
        } catch (HttpException $e) {
            if ($e->getStatusCode() === 404) {
                return null;
            }
            throw $e;
        }
    }

    public function update(int $id, array $data): bool
    {
        try {
            $this->httpClient->patch("{$this->endpoint}/{$id}", $data);
            return true;
        } catch (HttpException $e) {
            if ($e->getStatusCode() === 404) {
                throw new EntityNotFoundException($this->getEntityName(), $id, $e);
            }
            return false;
        }
    }

    public function delete(int $id): bool
    {
        try {
            $this->httpClient->delete("{$this->endpoint}/{$id}");
            return true;
        } catch (HttpException $e) {
            if ($e->getStatusCode() === 404) {
                throw new EntityNotFoundException($this->getEntityName(), $id, $e);
            }
            return false;
        }
    }

    abstract protected function getEntityName(): string;
    abstract protected function getEmbeddedKey(): string;
}
