<?php

namespace Application\Services;

require_once __DIR__ . '/../../domain/repositories/KategoriaRepository.php';

use Domain\Entities\Kategoria;
use Domain\Repositories\KategoriaRepository;

class KategoriaService{
    private KategoriaRepository $repository;
    public function __construct(KategoriaRepository $repository){
        $this->repository = $repository;
    }

    public function getCategories(): array{
        return $this->repository->findAll();
    }
    public function getCategory(int $id): ?Kategoria{
        if($id <= 0){
            return null;
        }
        return $this->repository->findById($id);
    }
}