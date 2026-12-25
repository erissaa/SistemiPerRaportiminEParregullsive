<?php
declare(strict_types=1);

class EmployeeRepository
{
    private PDO $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    public function getByDepartment(int $departmentId): array
    {
        $stmt = $this->db->prepare(
            "SELECT employee_id, full_name, email, department_id
             FROM employees
             WHERE department_id = :department_id
             ORDER BY full_name"
        );

        $stmt->execute([
            'department_id' => $departmentId
        ]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function findInDepartment(
        int $employeeId,
        int $departmentId
    ): ?array {
        $stmt = $this->db->prepare(
            "SELECT employee_id, full_name, email, department_id
             FROM employees
             WHERE employee_id = :employee_id
             AND department_id = :department_id"
        );

        $stmt->execute([
            'employee_id' => $employeeId,
            'department_id' => $departmentId
        ]);

        $employee = $stmt->fetch(PDO::FETCH_ASSOC);

        return $employee ?: null;
    }
}
