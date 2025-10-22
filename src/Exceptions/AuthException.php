<?php

namespace App\Exceptions;

class AuthException extends \Exception
{
    public function __construct(
        string $message,
        private array $context = [],
        \Throwable $previous = null
    ) {
        parent::__construct($message, 0, $previous);
    }

    public function getContext(): array
    {
        return $this->context;
    }
}
