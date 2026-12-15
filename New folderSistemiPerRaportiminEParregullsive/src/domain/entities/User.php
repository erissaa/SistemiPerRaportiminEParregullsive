<?php

namespace Domain\Entities;

class User
{
    private ?int $userId;
    private string $name;
    private string $email;
    private ?string $phone;

    public function __construct(
        string $name,
        string $email,
        ?string $phone = null,
        ?int $userId = null
    ) {
        $this->name = $name;
        $this->email = $email;
        $this->phone = $phone;
        $this->userId = $userId;
    }

    public function getUserId(): ?int
    {
        return $this->userId;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function getEmail(): string
    {
        return $this->email;
    }

    public function getPhone(): ?string
    {
        return $this->phone;
    }

    public function setUserId(int $userId): void
    {
        $this->userId = $userId;
    }
}
