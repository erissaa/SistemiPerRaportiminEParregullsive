<?php
declare(strict_types=1);

class EmployeeRepository
{
    public function __construct(private PDO $db) {}

    public function getByDepartment(int $departmentId): array
    {
        $sql = "SELECT
                    e.employeeId,
                    u.name,
                    u.email,
                    e.position,
                    e.availability
                FROM employee e
                JOIN users u ON e.employeeId = u.userId
                WHERE e.availability = 1
                ORDER BY u.name";

        return $this->db->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }

    public function findById(int $employeeId): ?array
    {
        $stmt = $this->db->prepare(
            "SELECT
                e.employeeId,
                u.name,
                u.email,
                e.position,
                e.availability
             FROM employee e
             JOIN users u ON e.employeeId = u.userId
             WHERE e.employeeId = :employeeId"
        );

        $stmt->execute(['employeeId' => $employeeId]);

        $employee = $stmt->fetch(PDO::FETCH_ASSOC);

        return $employee ?: null;
    }
}
