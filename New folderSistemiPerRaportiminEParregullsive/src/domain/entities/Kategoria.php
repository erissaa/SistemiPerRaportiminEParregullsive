<?php

namespace Domain\Entities;

class Kategoria
{
    private ?int $kategoriaId;
    private string $emri;
    private string $description;

    public function __construct(
        string $emri,
        string $description,
        ?int $kategoriaId = null
    ) {
        $this->emri = $emri;
        $this->description = $description;
        $this->kategoriaId = $kategoriaId;
    }

    public function getKategoriaId(): ?int
    {
        return $this->kategoriaId;
    }

    public function getEmri(): string
    {
        return $this->emri;
    }

    public function getDescription(): string
    {
        return $this->description;
    }
}