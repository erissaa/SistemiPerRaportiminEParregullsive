<?php

class ReopeningRepository
{
    private PDO $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    public function create(
        int $citizenId,
        int $reportId,
        string $reason
    ): bool {
        $sql = "INSERT INTO reopening_requests
                (citizen_id, report_id, reason)
                VALUES (?, ?, ?)";

        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            $citizenId,
            $reportId,
            $reason
        ]);
    }

    public function getByReport(int $reportId): array
    {
        $sql = "SELECT * FROM reopening_requests
                WHERE report_id = ?
                ORDER BY created_at DESC";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([$reportId]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function updateStatus(int $id, string $status): bool
    {
        $allowed = ["APPROVED", "REJECTED"];

        if (!in_array($status, $allowed, true)) {
            throw new InvalidArgumentException("Status i pavlefshëm.");
        }

        $sql = "UPDATE reopening_requests
                SET status = ?, reviewed_at = NOW()
                WHERE id = ?";

        $stmt = $this->db->prepare($sql);

        return $stmt->execute([$status, $id]);
    }
}
