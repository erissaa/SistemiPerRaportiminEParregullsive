<?php
declare(strict_types=1);

class Assignment
{
    public function __construct(
        public int $reportId,
        public int $departmentId,
        public int $employeeId,
        public ?int $assignmentId = null
    ) {
        if (
            $reportId <= 0 ||
            $departmentId <= 0 ||
            $employeeId <= 0
        ) {
            throw new InvalidArgumentException(
                "ID-të duhet të jenë pozitive."
            );
        }
    }
}
