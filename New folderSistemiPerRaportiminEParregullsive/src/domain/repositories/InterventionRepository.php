<?php

namespace Domain\Repositories;

require_once __DIR__ . '/../entities/Intervention.php';

use Domain\Entities\Intervention;

interface InterventionRepository
{
    public function save(Intervention $intervention): int;

    public function findById(int $interventionId): ?Intervention;

    public function findByReportId(int $raportiId): array;

    public function findByEmployeeId(int $employeeId): array;

    public function update(Intervention $intervention): bool;
}
