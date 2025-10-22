<?php

namespace App\Contracts;

interface RepositoryInterface
{
    public function create(array $data): array;
    public function find(int $id): ?array;
    public function update(int $id, array $data): bool;
    public function delete(int $id): bool;
}
