<?php

namespace Domain\Entities;

class Departamenti
{
    private ?int $departamentiId;
    private string $depemri;
    private string $description;
    private string $contact;

    public function __construct(
        string $depemri,
        string $description,
        string $contact,
        ?int $departamentiId = null
    ) {
        $this->depemri = $depemri;
        $this->description = $description;
        $this->contact = $contact;
        $this->departamentiId = $departamentiId;
    }

    public function getDepartamentiId(): ?int
    {
        return $this->departamentiId;
    }

    public function getDepemri(): string
    {
        return $this->depemri;
    }

    public function getDescription(): string
    {
        return $this->description;
    }

    public function getContact(): string
    {
        return $this->contact;
    }

    public function setDepartamentiId(int $departamentiId): void
    {
        $this->departamentiId = $departamentiId;
    }
}
