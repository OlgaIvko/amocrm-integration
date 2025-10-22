<?php

namespace App\Contracts;

use App\Exceptions\HttpException;

interface HttpClientInterface
{
    /**
     * @throws HttpException
     */
    public function get(string $endpoint, array $query = []): array;

    /**
     * @throws HttpException
     */
    public function post(string $endpoint, array $data = []): array;

    /**
     * @throws HttpException
     */
    public function patch(string $endpoint, array $data = []): array;

    /**
     * @throws HttpException
     */
    public function delete(string $endpoint): array;

    public function setAccessToken(string $token): void;
    public function setBaseDomain(string $domain): void;
}
