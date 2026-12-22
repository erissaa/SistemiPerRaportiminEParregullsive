<?php

namespace Domain\Entities;

require_once __DIR__ . '/ReportStatus.php';
require_once __DIR__ . '/ReportLocation.php';

use DateTimeImmutable;

class Raporti
{
    private ?int $raportiId = null;
    private string $titulli;
    private string $description;
    private ReportLocation $lokacioni;
    private ?string $photo;
    private DateTimeImmutable $createdAt;
    private string $statusi;
    private string $prioriteti;
    private int $citizenId;
    private int $kategoriaId;

    public function __construct(
        string $titulli,
        string $description,
        string $lokacioni,
        int $citizenId,
        int $kategoriaId,
        ?string $photo = null,
        ?int $raportiId = null,
        ?DateTimeImmutable $createdAt = null,
        string $statusi = ReportStatus::PENDING,
        string $prioriteti = "Normal"
    ) {
        $this->raportiId = $raportiId;
        $this->titulli = $titulli;
        $this->description = $description;
        $this->lokacioni = new ReportLocation($lokacioni);
        $this->citizenId = $citizenId;
        $this->kategoriaId = $kategoriaId;
        $this->photo = $photo;
        $this->createdAt = $createdAt ?? new DateTimeImmutable();
        $this->statusi = $statusi;
        $this->prioriteti = $prioriteti;
    }

    public function getRaportiId(): ?int
    {
        return $this->raportiId;
    }

    public function getTitulli(): string
    {
        return $this->titulli;
    }

    public function getDescription(): string
    {
        return $this->description;
    }

    public function getLokacioni(): string
    {
        return $this->lokacioni->getValue();
    }

    public function getReportLocation(): ReportLocation
    {
        return $this->lokacioni;
    }

    public function getPhoto(): ?string
    {
        return $this->photo;
    }

    public function getCreatedAt(): DateTimeImmutable
    {
        return $this->createdAt;
    }

    public function getStatusi(): string
    {
        return $this->statusi;
    }

    public function getPrioriteti(): string
    {
        return $this->prioriteti;
    }

    public function getCitizenId(): int
    {
        return $this->citizenId;
    }

    public function getKategoriaId(): int
    {
        return $this->kategoriaId;
    }

    public function editDetails(
        string $titulli,
        string $description,
        string $lokacioni,
        int $kategoriaId
    ): void {
        $this->titulli = $titulli;
        $this->description = $description;
        $this->lokacioni = new ReportLocation($lokacioni);
        $this->kategoriaId = $kategoriaId;
    }

    public function setStatusi(string $statusi): void
    {
        $this->statusi = $statusi;
    }
}
