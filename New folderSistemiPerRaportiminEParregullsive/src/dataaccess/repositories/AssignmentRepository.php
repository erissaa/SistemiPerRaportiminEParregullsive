<?php
declare(strict_types=1);

class AssignmentRepository
{
    private PDO $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    public function create(
        int $reportId,
        int $departmentId,
        int $employeeId
    ): int {
        $sql = "INSERT INTO assignments
                (report_id, department_id, employee_id,
                 assigned_at, status)
                VALUES
                (:report_id, :department_id, :employee_id,
                 NOW(), 'Assigned')";

        $stmt = $this->db->prepare($sql);

        $stmt->execute([
            'report_id' => $reportId,
            'department_id' => $departmentId,
            'employee_id' => $employeeId
        ]);

        return (int)$this->db->lastInsertId();
    }

    public function findByReport(int $reportId): array
    {
        $sql = "SELECT
                    a.assignment_id,
                    a.report_id,
                    a.department_id,
                    a.employee_id,
                    a.assigned_at,
                    a.status,
                    d.name AS department_name,
                    e.full_name AS employee_name
                FROM assignments a
                JOIN departments d
                    ON a.department_id = d.department_id
                JOIN employees e
                    ON a.employee_id = e.employee_id
                WHERE a.report_id = :report_id
                ORDER BY a.assigned_at DESC";

        $stmt = $this->db->prepare($sql);
        $stmt->execute(['report_id' => $reportId]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
