<?php
declare(strict_types=1);

class ReportEvaluation
{
    public function __construct(
        public int $reportId,
        public string $decision,
        public Priority $priority,
        public ?string $reason = null
    ) {
        if ($reportId <= 0) {
            throw new InvalidArgumentException(
                "ID e raportimit nuk është valide."
            );
        }

        if (!in_array($decision, ['Approved', 'Rejected'], true)) {
            throw new InvalidArgumentException(
                "Vendimi nuk është valid."
            );
        }

        if (
            $decision === 'Rejected' &&
            trim((string)$reason) === ''
        ) {
            throw new InvalidArgumentException(
                "Duhet të shkruhet arsyeja e refuzimit."
            );
        }
    }
}
