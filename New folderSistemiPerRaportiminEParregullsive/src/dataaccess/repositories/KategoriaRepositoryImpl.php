<?php

namespace DataAccess\Repositories;

require_once __DIR__ . '/../../domain/repositories/KategoriaRepository.php';
require_once __DIR__ . '/../database/DatabaseConnection.php';

use DataAccess\Database\DatabaseConnection;
use Domain\Entities\Kategoria;
use Domain\Repositories\KategoriaRepository;
use PDO;

class KategoriaRepositoryImpl implements KategoriaRepository{

    private PDO $connection;

    public function __construct(){
        $this->connection = DatabaseConnection::getConnection();

    }

    public function findAll(): array{
        $stmt =$this->connection->query(
            "SELECT * FROM kategoria order by emri"
        );

        return array_map(
            [$this, 'mapToCategory'],
            $stmt->fetchAll()
        );
    }

    public function findById(int $id): ?Kategoria{
        $stmt =$this->connection->prepare(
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