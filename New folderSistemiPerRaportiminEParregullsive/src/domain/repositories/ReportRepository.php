
<?php

namespace Domain\Repositories;

require_once __DIR__ . '/../entities/Raporti.php';

use Domain\Entities\Raporti;

interface ReportRepository
{
    public function save(Raporti $raporti): int;

    public function findById(int $id): ?Raporti;

    public function findByCitizen(int $citizenId): array;

    public function findByCategory(int $kategoriaId): array;

    public function findByStatus(string $statusi): array;

    public function update(Raporti $raporti): bool;

    public function delete(int $id): bool;
}
