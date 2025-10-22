<?php

namespace App\Repositories;

use App\Entities\Contact;

class ContactRepository extends BaseRepository
{
    protected string $endpoint = '/contacts';

    public function createContact(Contact $contact): array
    {
        return $this->create([$contact->toArray()]);
    }

    public function findContact(int $id): ?array
    {
        return $this->find($id);
    }

    public function updateContact(Contact $contact): bool
    {
        if (!$contact->getId()) {
            throw new \InvalidArgumentException('Contact ID is required for update');
        }

        return $this->update($contact->getId(), $contact->toArray());
    }

    protected function getEntityName(): string
    {
        return 'Contact';
    }

    protected function getEmbeddedKey(): string
    {
        return 'contacts';
    }
}
