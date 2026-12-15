<?php

namespace Domain\Entities;

class Employee extends User
{
    private string $position;
    private bool $availability;

    public function __construct(
        string $name,
        string $email,
        string $position,
        bool $availability = true,
        ?string $phone = null,
        ?int $userId = null
    ) {
        parent::__construct($name, $email, $phone, $userId);

        $this->position = $position;
        $this->availability = $availability;
    }

    public function getPosition(): string
    {
        return $this->position;
    }

    public function isAvailable(): bool
    {
        return $this->availability;
    }

    public function setAvailability(bool $availability): void
    {
        $this->availability = $availability;
    }
}
