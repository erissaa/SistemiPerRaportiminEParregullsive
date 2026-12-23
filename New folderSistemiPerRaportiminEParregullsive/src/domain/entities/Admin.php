<?php

namespace Domain\Entities;

use DateTimeImmutable;

class Admin extends User
{
    private string $position;
    private DateTimeImmutable $employmentDate;

    public function __construct(
        string $name,
        string $email,
        string $position,
        ?DateTimeImmutable $employmentDate = null,
        ?string $phone = null,
        ?int $userId = null
    ) {
        parent::__construct($name, $email, $phone, $userId);

        $this->position = $position;
        $this->employmentDate = $employmentDate ?? new DateTimeImmutable();
    }

    public function getPosition(): string
    {
        return $this->position;
    }

    public function setPosition(string $position): void
    {
        $this->position = $position;
    }

    public function getEmploymentDate(): DateTimeImmutable
    {
        return $this->employmentDate;
    }

    public function setEmploymentDate(DateTimeImmutable $employmentDate): void
    {
        $this->employmentDate = $employmentDate;
    }
}
