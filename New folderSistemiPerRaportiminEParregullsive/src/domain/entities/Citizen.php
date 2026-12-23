<?php

namespace Domain\Entities;

use DateTimeImmutable;

class Citizen extends User
{
    private DateTimeImmutable $registrationDate;
    private string $address;

    public function __construct(
        string $name,
        string $email,
        string $address,
        ?DateTimeImmutable $registrationDate = null,
        ?string $phone = null,
        ?int $userId = null
    ) {
        parent::__construct($name, $email, $phone, $userId);

        $this->registrationDate =
            $registrationDate ?? new DateTimeImmutable();
        $this->address = $address;
    }

    public function getRegistrationDate(): DateTimeImmutable
    {
        return $this->registrationDate;
    }

    public function setRegistrationDate(
        DateTimeImmutable $registrationDate
    ): void {
        $this->registrationDate = $registrationDate;
    }

    public function getAddress(): string
    {
        return $this->address;
    }

    public function setAddress(string $address): void
    {
        $this->address = $address;
    }
}
