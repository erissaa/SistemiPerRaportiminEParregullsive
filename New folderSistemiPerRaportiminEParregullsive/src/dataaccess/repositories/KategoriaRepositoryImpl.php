<?php

namespace DataAccess\Repositories;

require_once __DIR__ . '/AbstractRepository.php';
require_once __DIR__ . '/../../domain/repositories/KategoriaRepository.php';
require_once __DIR__ . '/../../domain/entities/Kategoria.php';

use Domain\Entities\Kategoria;
use Domain\Repositories\KategoriaRepository;

class KategoriaRepositoryImpl extends AbstractRepository
    implements KategoriaRepository
{
    public function findAll(): array
    {
        $stmt = $this->connection->query(
            "SELECT * FROM kategoria ORDER BY emri"
        );

        return array_map(
            [$this, 'mapToCategory'],
            $stmt->fetchAll()
        );
    }

    public function findById(int $id): ?Kategoria
    {
        $stmt = $this->connection->prepare(
            "SELECT * FROM kategoria WHERE kategoriaId = ?"
        );

        $stmt->execute([$id]);

        $row = $stmt->fetch();

        return $row ? $this->mapToCategory($row) : null;
    }

    private function mapToCategory(array $row): Kategoria
    {
        return new Kategoria(
            $row['emri'],
            $row['description'],
            (int) $row['kategoriaId']
        );
    }
}