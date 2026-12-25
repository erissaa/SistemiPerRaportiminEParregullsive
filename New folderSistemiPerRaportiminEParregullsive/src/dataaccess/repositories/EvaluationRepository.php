<?php
declare(strict_types=1);

class EvaluationRepository
{
    private PDO $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    public function save(
        int $reportId,
        string $decision,
        string $priority,
        ?string $reason
    ): int {
        $sql = "INSERT INTO evaluations
                (report_id, decision, priority, reason, evaluated_at)
                VALUES
                (:report_id, :decision, :priority, :reason, NOW())";

        $stmt = $this->db->prepare($sql);

        $stmt->execute([
            'report_id' => $reportId,
            'decision' => $decision,
            'priority' => $priority,
            'reason' => $reason
        ]);

        return (int)$this->db->lastInsertId();
    }
}
