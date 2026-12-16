<?php

class FeedbackRepository
{
    private PDO $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    public function create(
        int $citizenId,
        int $reportId,
        int $rating,
        string $comment
    ): bool {
        $sql = "INSERT INTO feedback
                (citizen_id, report_id, rating, comment)
                VALUES (?, ?, ?, ?)";

        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            $citizenId,
            $reportId,
            $rating,
            $comment
        ]);
    }

    public function getByReport(int $reportId): array
    {
        $sql = "SELECT * FROM feedback WHERE report_id = ?";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([$reportId]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getAverageRating(int $reportId): float
    {
        $sql = "SELECT AVG(rating) FROM feedback WHERE report_id = ?";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([$reportId]);

        return (float) $stmt->fetchColumn();
    }
}
