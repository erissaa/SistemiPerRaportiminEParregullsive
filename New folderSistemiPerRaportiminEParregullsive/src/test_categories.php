<?php

require_once __DIR__ . '/dataaccess/repositories/KategoriaRepositoryImpl.php';
require_once __DIR__ . '/application/application/KategoriaService.php';

use DataAccess\Repositories\KategoriaRepositoryImpl;
use Application\Services\KategoriaService;

$repository = new KategoriaRepositoryImpl();
$service = new KategoriaService($repository);

$categories = $service->getCategories();

foreach ($categories as $category) {
    echo $category->getKategoriaId() . " - ";
    echo $category->getEmri() . PHP_EOL;
}