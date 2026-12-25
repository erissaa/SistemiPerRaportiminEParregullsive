<?php
declare(strict_types=1);

class AssignmentRepository
{
    public function __construct(private PDO $db) {}

    public function create(
        int $reportId,
        int $departmentId,
        int $employeeId
    ): int {
        $sql = "INSERT INTO assignment
                (raportiId, departamentiId, employeeId, status)
                VALUES
                (:reportId, :departmentId, :employeeId, 'Assigned')";

        $stmt = $this->db->prepare($sql);

        $stmt->execute([
            'reportId' => $reportId,
            'departmentId' => $departmentId,
            'employeeId' => $employeeId
        ]);

        return (int) $this->db->lastInsertId();
    }

    public function findByReport(int $reportId): array
    {
        $sql = "SELECT
                    a.assignmentId,
                    a.raportiId,
                    a.assignedAt,
                    a.status,
                    d.depemri,
                    u.name AS employeeName
                FROM assignment a
                JOIN departamenti d
                    ON a.departamentiId = d.departamentiId
                JOIN employee e
                    ON a.employeeId = e.employeeId
                JOIN users u
                    ON e.employeeId = u.userId
                WHERE a.raportiId = :reportId
                ORDER BY a.assignedAt DESC";

        $stmt = $this->db->prepare($sql);
        $stmt->execute(['reportId' => $reportId]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
