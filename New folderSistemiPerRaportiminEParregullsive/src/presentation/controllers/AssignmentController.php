<?php
declare(strict_types=1);

require_once __DIR__ . '/../../domain/entities/Priority.php';

class AssignmentController
{
    public function __construct(
        private AssignmentService $service
    ) {}

    public function getPendingReports(): array
    {
        return $this->service->getPendingReports();
    }

    public function evaluateFromPost(int $adminId): void
    {
        $reportId = filter_input(
            INPUT_POST,
            'raportiId',
            FILTER_VALIDATE_INT
        );

        $decision = $_POST['decision'] ?? '';
        $priorityValue = $_POST['prioriteti'] ?? '';
        $reason = trim($_POST['reason'] ?? '');

        if (!$reportId) {
            throw new InvalidArgumentException(
                "ID e raportimit nuk është valide."
            );
        }

        $priority = Priority::tryFrom($priorityValue);

        if (!$priority) {
            throw new InvalidArgumentException(
                "Prioriteti nuk është valid."
            );
        }

        $this->service->evaluateReport(
            $reportId,
            $adminId,
            $decision,
            $priority,
            $reason !== '' ? $reason : null
        );
    }

    public function assignFromPost(): int
    {
        $reportId = filter_input(
            INPUT_POST,
            'raportiId',
            FILTER_VALIDATE_INT
        );

        $departmentId = filter_input(
            INPUT_POST,
            'departamentiId',
            FILTER_VALIDATE_INT
        );

        $employeeId = filter_input(
            INPUT_POST,
            'employeeId',
            FILTER_VALIDATE_INT
        );

        if (!$reportId || !$departmentId || !$employeeId) {
            throw new InvalidArgumentException(
                "Plotëso të gjitha fushat."
            );
        }

        return $this->service->assignReport(
            $reportId,
            $departmentId,
            $employeeId
        );
    }
}
