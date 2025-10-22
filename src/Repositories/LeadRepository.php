<?php

namespace App\Repositories;

use App\Entities\Lead;

class LeadRepository extends BaseRepository
{
    protected string $endpoint = '/leads';

    public function createLead(Lead $lead): array
    {
        return $this->create([$lead->toArray()]);
    }

    public function findLead(int $id): ?array
    {
        return $this->find($id);
    }

    public function updateLead(Lead $lead): bool
    {
        if (!$lead->getId()) {
            throw new \InvalidArgumentException('Lead ID is required for update');
        }

        return $this->update($lead->getId(), $lead->toArray());
    }

    protected function getEntityName(): string
    {
        return 'Lead';
    }

    protected function getEmbeddedKey(): string
    {
        return 'leads';
    }
}
