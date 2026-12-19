<?php

namespace DataAccess\Repositories;

require_once __DIR__ . '/../../domain/repositories/ReportRepository.php';
require_once __DIR__ . '/../database/DatabaseConnection.php';

use DataAccess\Database\DatabaseConnection;
use Domain\Entities\Raporti;
use Domain\Repositories\ReportRepository;
use DateTimeImmutable;
use PDO;

class ReportRepositoryImpl implements ReportRepository{
    private PDO $connection;

    public function __construct(){

        $this->connection= DatabaseConnection::getConnection();
    }

    public function save(Raporti $raporti): int{
        $sql = "INSERT INTO raporti(
        titulli, description, lokacioni, photo,
        createdAt, statusi, prioriteti, citizenId,kategoriaId)
        VALUES (?,?,?,?,?,?,?,?,?)";

        $stmt= $this->connection->prepare($sql);

        $stmt->execute([
            $raporti->getTitulli(),
            $raporti->getDescription(),
            $raporti->getLokacioni(),
            $raporti->getPhoto(),
            $raporti->getCreatedAt()->format('Y-m-d H:i:s'),
            $raporti->getStatusi(),
            $raporti->getPrioriteti(),
            $raporti->getCitizenId(),
            $raporti->getKategoriaId()
        ]);

        return (int) $this->connection->lastInsertId();
    }
    public function findById(int $id): ?Raporti{
        $stmt =$this->connection->prepare(
            "SELECT * FROM raporti WHERE raportiId = ?"
        );

        $stmt->execute([$id]);
        $row = $stmt->fetch();
        return $row ? $this->mapToReport($row): null;
    }

    public function findByCitizen(int $citizenId): array{
        $stmt = $this->connection->prepare(
            "SELECT * FROM raporti WHERE citizenId = ?"
        );

        $stmt->execute([$citizenId]);

        $stmt->execute([$citizenId]);

        return array_map(
            [
                $this, 'mapToReport'
            ], $stmt->fetchAll()
        );
    }

    public function findByCategory(int $kategoriaId): array {
        $stmt =$this->connection->prepare(
           "SELECT * FROM raporti WHERE kategoriaId = ?" 
        );

        $stmt->execute([$kategoriaId]);

        return array_map(
            [$this, 'mapToReport'],
            $stmt->fetchAll()
        );
    }

     public function findByStatus(string $statusi): array
    {
        $stmt = $this->connection->prepare(
            "SELECT * FROM raporti WHERE statusi = ?"
        );

        $stmt->execute([$statusi]);

        return array_map(
            [$this, 'mapToReport'],
            $stmt->fetchAll()
        );
    }

    public function update(Raporti $raporti): bool
    {
        $sql = "UPDATE raporti SET
                titulli = ?,
                description = ?,
                lokacioni = ?,
                photo = ?,
                statusi = ?,
                prioriteti = ?,
                kategoriaId = ?
                WHERE raportiId = ?";

        $stmt = $this->connection->prepare($sql);

        return $stmt->execute([
            $raporti->getTitulli(),
            $raporti->getDescription(),
            $raporti->getLokacioni(),
            $raporti->getPhoto(),
            $raporti->getStatusi(),
            $raporti->getPrioriteti(),
            $raporti->getKategoriaId(),
            $raporti->getRaportiId()
        ]);
    }

    public function delete(int $id): bool
    {
        $stmt = $this->connection->prepare(
            "DELETE FROM raporti WHERE raportiId = ?"
        );

        $stmt->execute([$id]);

        return $stmt->rowCount() > 0;
    }


    private function mapToReport(array $row): Raporti
    {
        return new Raporti(
            $row['titulli'],
            $row['description'],
            $row['lokacioni'],
            (int) $row['citizenId'],
            (int) $row['kategoriaId'],
            $row['photo'],
            (int) $row['raportiId'],
            new DateTimeImmutable($row['createdAt']),
            $row['statusi'],
            $row['prioriteti']
        );
    }
}