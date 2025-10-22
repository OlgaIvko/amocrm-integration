<?php

namespace App\Http;

use App\Contracts\HttpClientInterface;
use App\Exceptions\HttpException;
use GuzzleHttp\Client;
use GuzzleHttp\Exception\GuzzleException;
use GuzzleHttp\Exception\RequestException;

class GuzzleHttpClient implements HttpClientInterface
{
    private Client $client;
    private string $accessToken = '';
    private string $baseDomain = '';

    public function __construct(array $config = [])
    {
        $this->client = new Client(array_merge([
            'timeout' => 30,
            'connect_timeout' => 10,
            'http_errors' => true,
        ], $config));
    }

    public function setAccessToken(string $token): void
    {
        $this->accessToken = $token;
    }

    public function setBaseDomain(string $domain): void
    {
        $this->baseDomain = $domain;
    }

    public function get(string $endpoint, array $query = []): array
    {
        return $this->request('GET', $endpoint, [
            'query' => $query
        ]);
    }

    public function post(string $endpoint, array $data = []): array
    {
        return $this->request('POST', $endpoint, [
            'json' => $data
        ]);
    }

    public function patch(string $endpoint, array $data = []): array
    {
        return $this->request('PATCH', $endpoint, [
            'json' => $data
        ]);
    }

    public function delete(string $endpoint): array
    {
        return $this->request('DELETE', $endpoint);
    }

    private function request(string $method, string $endpoint, array $options = []): array
    {
        $url = sprintf('https://%s.amocrm.ru/api/v4%s', $this->baseDomain, $endpoint);

        $defaultOptions = [
            'headers' => [
                'Authorization' => 'Bearer ' . $this->accessToken,
                'Content-Type' => 'application/json',
                'User-Agent' => 'AmoCRM-Integration/1.0'
            ]
        ];

        try {
            $response = $this->client->request($method, $url, array_merge_recursive($defaultOptions, $options));

            return json_decode($response->getBody()->getContents(), true) ?? [];
        } catch (RequestException $e) {
            $response = $e->getResponse();
            $statusCode = $response ? $response->getStatusCode() : 0;
            $responseBody = $response ? $response->getBody()->getContents() : '';

            throw new HttpException(
                "HTTP request failed: {$e->getMessage()}",
                $statusCode,
                json_decode($responseBody, true) ?? []
            );
        } catch (GuzzleException $e) {
            throw new HttpException("HTTP client error: {$e->getMessage()}", 0);
        }
    }
}
