<?php
declare(strict_types=1);

class DepartmentRepository
{
    public function __construct(private PDO $db) {}

    public function getAll(): array
    {
        $sql = "SELECT departamentiId, depemri, description
                FROM departamenti
                ORDER BY depemri";

        return $this->db->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }
}
