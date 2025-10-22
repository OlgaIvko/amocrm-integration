<?php

namespace App\Exceptions;

class HttpException extends \Exception
{
    public function __construct(
        string $message,
        private int $statusCode,
        private array $response = [],
        \Throwable $previous = null
    ) {
        parent::__construct($message, $statusCode, $previous);
    }

    public function getStatusCode(): int
    {
        return $this->statusCode;
    }

    public function getResponse(): array
    {
        return $this->response;
    }
}
