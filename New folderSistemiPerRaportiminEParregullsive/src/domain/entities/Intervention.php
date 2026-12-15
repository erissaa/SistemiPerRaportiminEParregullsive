<?php

namespace Domain\Entities;

use DateTimeImmutable;

class Intervention
{
    public const PENDING = "Pending";
    public const IN_PROGRESS = "In Progress";
    public const COMPLETED = "Completed";
    public const CANCELLED = "Cancelled";

    private ?int $interventionId;
    private string $description;
    private DateTimeImmutable $startDate;
    private ?DateTimeImmutable $endDate;
    private string $status;
    private int $raportiId;
    private int $departamentiId;
    private ?int $employeeId;

    public function __construct(
        string $description,
        int $raportiId,
        int $departamentiId,
        ?int $employeeId = null,
        ?DateTimeImmutable $startDate = null,
        ?DateTimeImmutable $endDate = null,
        string $status = self::PENDING,
        ?int $interventionId = null
    ) {
        $this->description = $description;
        $this->raportiId = $raportiId;
        $this->departamentiId = $departamentiId;
        $this->employeeId = $employeeId;
        $this->startDate = $startDate ?? new DateTimeImmutable();
        $this->endDate = $endDate;
        $this->status = $status;
        $this->interventionId = $interventionId;
    }

    public function getInterventionId(): ?int
    {
        return $this->interventionId;
    }

    public function getDescription(): string
    {
        return $this->description;
    }

    public function getStartDate(): DateTimeImmutable
    {
        return $this->startDate;
    }

    public function getEndDate(): ?DateTimeImmutable
    {
        return $this->endDate;
    }

    public function getStatus(): string
    {
        return $this->status;
    }

    public function getRaportiId(): int
    {
        return $this->raportiId;
    }

    public function getDepartamentiId(): int
    {
        return $this->departamentiId;
    }

    public function getEmployeeId(): ?int
    {
        return $this->employeeId;
    }

    public function setInterventionId(int $interventionId): void
    {
        $this->interventionId = $interventionId;
    }

    public function assignEmployee(int $employeeId): void
    {
        $this->employeeId = $employeeId;
    }

    public function setStatus(string $status): void
    {
        $this->status = $status;

        if ($status === self::COMPLETED) {
            $this->endDate = new DateTimeImmutable();
        }
    }

    public function complete(): void
    {
        $this->setStatus(self::COMPLETED);
    }
}
