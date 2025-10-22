<?php

namespace App\Entities;

class Contact
{
    public function __construct(
        private string $name,
        private ?string $email = null,
        private ?string $phone = null,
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

    public function getEmail(): ?string
    {
        return $this->email;
    }

    public function getPhone(): ?string
    {
        return $this->phone;
    }

    public function toArray(): array
    {
        return [
            'name' => $this->name,
            'custom_fields_values' => $this->buildCustomFields()
        ];
    }

    private function buildCustomFields(): array
    {
        $fields = [];

        if ($this->email) {
            $fields[] = [
                'field_code' => 'EMAIL',
                'values' => [
                    ['value' => $this->email, 'enum_code' => 'WORK']
                ]
            ];
        }

        if ($this->phone) {
            $fields[] = [
                'field_code' => 'PHONE',
                'values' => [
                    ['value' => $this->phone, 'enum_code' => 'WORK']
                ]
            ];
        }

        return $fields;
    }

    public static function fromArray(array $data): self
    {
        $contact = new self(
            $data['name'],
            $data['email'] ?? null,
            $data['phone'] ?? null,
            $data['id'] ?? null
        );

        return $contact;
    }
}
