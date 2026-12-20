<?php

namespace Domain\Repositories;

require_once __DIR__ . '/../entities/Kategoria.php';

use Domain\Entities\Kategoria;

interface KategoriaRepository{

    public function findAll():array;
    public function findById(int $id): ?Kategoria;
}