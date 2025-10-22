<?php

namespace App\Contracts;

interface TokenStorageInterface
{
    public function save(array $tokenData): bool;
    public function get(): ?array;
    public function clear(): bool;
    public function exists(): bool;
}
