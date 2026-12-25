<?php
declare(strict_types=1);

require_once __DIR__ . '/../../domain/entities/Priority.php';
require_once __DIR__ . '/../../domain/entities/Assignment.php';
require_once __DIR__ . '/../../domain/entities/ReportEvaluation.php';

require_once __DIR__ . '/../../dataaccess/repositories/AssignmentRepository.php';
require_once __DIR__ . '/../../dataaccess/repositories/EvaluationRepository.php';
require_once __DIR__ . '/../../dataaccess/repositories/EmployeeRepository.php';

class AssignmentService
{
    public function __construct(
        private PDO $db,
        private AssignmentRepository $assignmentRepository,
        private EvaluationRepository $evaluationRepository,
        private EmployeeRepository $employeeRepository
    ) {}

    // Merr raportimet që presin vlerësim.
    public function getPendingReports(): array
    {
        $stmt = $this->db->prepare(
            "SELECT *
             FROM reports
             WHERE status = 'Pending'
             ORDER BY report_id DESC"
        );

        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Aprovo ose refuzo raportimin.
    public function evaluateReport(
        int $reportId,
        string $decision,
        Priority $priority,
        ?string $reason = null
    ): void {
        $evaluation = new ReportEvaluation(
            $reportId,
            $decision,
            $priority,
            $reason
        );

        $this->db->beginTransaction();

        try {
            $check = $this->db->prepare(
                "SELECT report_id FROM reports
                 WHERE report_id = :id"
            );
            $check->execute(['id' => $reportId]);

            if (!$check->fetch()) {
                throw new RuntimeException("Raportimi nuk ekziston.");
            }

            $this->evaluationRepository->save(
                $evaluation->reportId,
                $evaluation->decision,
                $evaluation->priority->value,
                $evaluation->reason
            );

            $stmt = $this->db->prepare(
                "UPDATE reports
                 SET status = :status
                 WHERE report_id = :id"
            );

            $stmt->execute([
                'status' => $decision,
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

    // Cakto raportimin te departamenti dhe punonjësi.
    public function assignReport(
        int $reportId,
        int $departmentId,
        int $employeeId
    ): int {
        $employee = $this->employeeRepository->findInDepartment(
            $employeeId,
            $departmentId
        );

        if ($employee === null) {
            throw new InvalidArgumentException(
                "Punonjësi nuk i përket këtij departamenti."
            );
        }

        $this->db->beginTransaction();

        try {
            $check = $this->db->prepare(
                "SELECT report_id, status
                 FROM reports
                 WHERE report_id = :id"
            );
            $check->execute(['id' => $reportId]);

            $report = $check->fetch(PDO::FETCH_ASSOC);

            if (!$report) {
                throw new RuntimeException("Raportimi nuk ekziston.");
            }

            if ($report['status'] !== 'Approved') {
                throw new RuntimeException(
                    "Vetëm raportimet e aprovuara mund të caktohen."
                );
            }

            $assignmentId = $this->assignmentRepository->create(
                $reportId,
                $departmentId,
                $employeeId
            );

            $stmt = $this->db->prepare(
                "UPDATE reports
                 SET status = 'Assigned'
                 WHERE report_id = :id"
            );

            $stmt->execute(['id' => $reportId]);

            $this->db->commit();

            return $assignmentId;

        } catch (Throwable $e) {
            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }

            throw $e;
        }
    }

    // Shfaq historikun e caktimeve të raportimit.
    public function getAssignmentDetails(int $reportId): array
    {
        return $this->assignmentRepository->findByReport($reportId);
    }
}
