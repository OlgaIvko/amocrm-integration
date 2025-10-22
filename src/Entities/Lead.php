<?php

namespace App\Entities;

class Lead
{
    public function __construct(
        private string $name,
        private int $price = 0,
        private ?int $contactId = null,
        private ?int $id = null
    ) {}

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function getPrice(): int
    {
        return $this->price;
    }

    public function getContactId(): ?int
    {
        return $this->contactId;
    }

    public function toArray(): array
    {
        $data = [
            'name' => $this->name,
            'price' => $this->price
        ];

        if ($this->contactId) {
            $data['_embedded'] = [
                'contacts' => [['id' => $this->contactId]]
            ];
        }

        return $data;
    }

    public static function fromArray(array $data): self
    {
        return new self(
            $data['name'],
            $data['price'] ?? 0,
            $data['contact_id'] ?? null,
            $data['id'] ?? null
        );
    }
}
