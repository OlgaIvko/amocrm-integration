<?php

namespace App\Exceptions;

class EntityNotFoundException extends \Exception
{
    public function __construct(
        string $entity,
        private int $entityId,
        \Throwable $previous = null
    ) {
        parent::__construct("{$entity} with ID {$entityId} not found", 0, $previous);
    }

    public function getEntityId(): int
    {
        return $this->entityId;
    }
}
