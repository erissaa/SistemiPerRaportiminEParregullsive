<?php
declare(strict_types=1);

class EvaluationRepository
{
    public function __construct(private PDO $db) {}

    public function save(
        int $reportId,
        int $adminId,
        string $decision,
        string $priority,
        ?string $reason
    ): int {
        $sql = "INSERT INTO evaluation
                (raportiId, adminId, decision, prioriteti, reason)
                VALUES
                (:reportId, :adminId, :decision, :priority, :reason)";

        $stmt = $this->db->prepare($sql);

        $stmt->execute([
            'reportId' => $reportId,
            'adminId' => $adminId,
            'decision' => $decision,
            'priority' => $priority,
            'reason' => $reason
        ]);

        return (int) $this->db->lastInsertId();
    }
}
