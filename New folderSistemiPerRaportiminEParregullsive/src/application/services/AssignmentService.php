<?php
declare(strict_types=1);

require_once __DIR__ . '/../../domain/entities/Priority.php';
require_once __DIR__ . '/../../dataaccess/repositories/EvaluationRepository.php';
require_once __DIR__ . '/../../dataaccess/repositories/AssignmentRepository.php';
require_once __DIR__ . '/../../dataaccess/repositories/EmployeeRepository.php';

class AssignmentService
{
    public function __construct(
        private PDO $db,
        private EvaluationRepository $evaluationRepository,
        private AssignmentRepository $assignmentRepository,
        private EmployeeRepository $employeeRepository
    ) {}

    public function getPendingReports(): array
    {
        $stmt = $this->db->prepare(
            "SELECT *
             FROM raporti
             WHERE statusi = 'Pending'
             ORDER BY createdAt DESC"
        );

        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function evaluateReport(
        int $reportId,
        int $adminId,
        string $decision,
        Priority $priority,
        ?string $reason = null
    ): void {
        if (!in_array($decision, ['Approved', 'Rejected'], true)) {
            throw new InvalidArgumentException("Vendim jo valid.");
        }

        if ($decision === 'Rejected' && trim((string)$reason) === '') {
            throw new InvalidArgumentException(
                "Duhet të jepet arsyeja e refuzimit."
            );
        }

        $this->db->beginTransaction();

        try {
            $check = $this->db->prepare(
                "SELECT raportiId
                 FROM raporti
                 WHERE raportiId = :id
                 AND statusi = 'Pending'
                 FOR UPDATE"
            );

            $check->execute(['id' => $reportId]);

            if (!$check->fetch()) {
                throw new RuntimeException(
                    "Raportimi nuk ekziston ose nuk është në pritje."
                );
            }

            $this->evaluationRepository->save(
                $reportId,
                $adminId,
                $decision,
                $priority->value,
                $reason
            );

            $update = $this->db->prepare(
                "UPDATE raporti
                 SET statusi = :status,
                     prioriteti = :priority
                 WHERE raportiId = :id"
            );

            $update->execute([
                'status' => $decision,
                'priority' => $priority->value,
                'id' => $reportId
            ]);

            $this->db->commit();

        } catch (Throwable $e) {
            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }

            throw $e;
        }
    }


    public function assignReport(
        int $reportId,
        int $departmentId,
        int $employeeId
    ): int {
        $employee = $this->employeeRepository->findById($employeeId);

        if (!$employee || !$employee['availability']) {
            throw new RuntimeException(
                "Punonjësi nuk ekziston ose nuk është i disponueshëm."
            );
        }

        $this->db->beginTransaction();

        try {
            $check = $this->db->prepare(
                "SELECT raportiId
                 FROM raporti
                 WHERE raportiId = :id
                 AND statusi = 'Approved'
                 FOR UPDATE"
            );

            $check->execute(['id' => $reportId]);

            if (!$check->fetch()) {
                throw new RuntimeException(
                    "Vetëm raportimet e aprovuara mund të caktohen."
                );
            }

            $assignmentId = $this->assignmentRepository->create(
                $reportId,
                $departmentId,
                $employeeId
            );

            $update = $this->db->prepare(
                "UPDATE raporti
                 SET statusi = 'Assigned'
                 WHERE raportiId = :id"
            );

            $update->execute(['id' => $reportId]);

            $this->db->commit();

            return $assignmentId;

        } catch (Throwable $e) {
            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }

            throw $e;
        }
    }

    public function getAssignmentHistory(int $reportId): array
    {
        return $this->assignmentRepository->findByReport($reportId);
    }
}
