<?php

namespace DataAccess\Repositories;

require_once __DIR__ . '/../../domain/repositories/InterventionRepository.php';
require_once __DIR__ . '/../database/DatabaseConnection.php';

use DataAccess\Database\DatabaseConnection;
use DateTimeImmutable;
use Domain\Entities\Intervention;
use Domain\Repositories\InterventionRepository;
use PDO;

class InterventionRepositoryImpl implements InterventionRepository
{
    private PDO $connection;

    public function __construct()
    {
        $this->connection = DatabaseConnection::getConnection();
    }

    public function save(Intervention $intervention): int
    {
        $sql = "INSERT INTO intervention (
                    description,
                    startDate,
                    endDate,
                    status,
                    raportiId,
                    departamentiId,
                    employeeId
                ) VALUES (?, ?, ?, ?, ?, ?, ?)";

        $stmt = $this->connection->prepare($sql);
        $stmt->execute([
            $intervention->getDescription(),
            $intervention->getStartDate()->format('Y-m-d H:i:s'),
            $intervention->getEndDate()?->format('Y-m-d H:i:s'),
            $intervention->getStatus(),
            $intervention->getRaportiId(),
            $intervention->getDepartamentiId(),
            $intervention->getEmployeeId()
        ]);

        return (int) $this->connection->lastInsertId();
    }

    public function findById(int $interventionId): ?Intervention
    {
        $stmt = $this->connection->prepare(
            "SELECT * FROM intervention WHERE interventionId = ?"
        );
        $stmt->execute([$interventionId]);
        $row = $stmt->fetch();

        return $row ? $this->mapToIntervention($row) : null;
    }

    public function findByReportId(int $raportiId): array
    {
        $stmt = $this->connection->prepare(
            "SELECT * FROM intervention WHERE raportiId = ?"
        );
        $stmt->execute([$raportiId]);

        return array_map(
            [$this, 'mapToIntervention'],
            $stmt->fetchAll()
        );
    }

    public function findByEmployeeId(int $employeeId): array
    {
        $stmt = $this->connection->prepare(
            "SELECT * FROM intervention WHERE employeeId = ?"
        );
        $stmt->execute([$employeeId]);

        return array_map(
            [$this, 'mapToIntervention'],
            $stmt->fetchAll()
        );
    }

    public function update(Intervention $intervention): bool
    {
        $sql = "UPDATE intervention SET
                    description = ?,
                    startDate = ?,
                    endDate = ?,
                    status = ?,
                    raportiId = ?,
                    departamentiId = ?,
                    employeeId = ?
                WHERE interventionId = ?";

        $stmt = $this->connection->prepare($sql);

        return $stmt->execute([
            $intervention->getDescription(),
            $intervention->getStartDate()->format('Y-m-d H:i:s'),
            $intervention->getEndDate()?->format('Y-m-d H:i:s'),
            $intervention->getStatus(),
            $intervention->getRaportiId(),
            $intervention->getDepartamentiId(),
            $intervention->getEmployeeId(),
            $intervention->getInterventionId()
        ]);
    }

    private function mapToIntervention(array $row): Intervention
    {
        return new Intervention(
            $row['description'],
            (int) $row['raportiId'],
            (int) $row['departamentiId'],
            $row['employeeId'] === null ? null : (int) $row['employeeId'],
            new DateTimeImmutable($row['startDate']),
            $row['endDate'] === null
                ? null
                : new DateTimeImmutable($row['endDate']),
            $row['status'],
            (int) $row['interventionId']
        );
    }
}
