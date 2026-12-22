<?php

namespace Domain\Entities;

require_once __DIR__ . '/Raporti.php';

class ReportCollection
{
    private array $reports;

    public function __construct(array $reports)
    {
        $this->reports = $reports;
    }

    public function filter(
        ?int $kategoriaId = null,
        ?string $statusi = null
    ): array {
        $result = [];

        foreach ($this->reports as $raporti) {
            if (
                $kategoriaId !== null &&
                $raporti->getKategoriaId() !== $kategoriaId
            ) {
                continue;
            }

            if (
                $statusi !== null &&
                $raporti->getStatusi() !== $statusi
            ) {
                continue;
            }

            $result[] = $raporti;
        }

        return $result;
    }
}