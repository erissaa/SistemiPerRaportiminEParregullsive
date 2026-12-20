<?php

namespace Presentation\Controllers;

require_once __DIR__ . '/../../application/application/ReportService.php';
require_once __DIR__ . '/../../application/application/KategoriaService.php';

use Application\Services\ReportService;
use Application\Services\KategoriaService;
use Domain\Entities\Raporti;

class ReportController
{
    private ReportService $service;
    private KategoriaService $kategoriaService;

    public function __construct(ReportService $service, KategoriaService $kategoriaService)
    {
        $this->service = $service;
        $this->kategoriaService = $kategoriaService;
    }

    public function createReport(
    string $titulli,
    string $description,
    string $lokacioni,
    int $citizenId,
    int $kategoriaId,
    array $photo
): int {
    return $this->service->createReport(
        $titulli,
        $description,
        $lokacioni,
        $citizenId,
        $kategoriaId,
        $photo
    );
}

    public function viewReport(
        int $id,
        int $citizenId
    ): Raporti {
        return $this->service->getReport(
            $id,
            $citizenId
        );
    }

    public function listReports(int $citizenId): array
    {
        return $this->service->getCitizenReports(
            $citizenId
        );
    }

    public function editReport(
        int $id,
        int $citizenId,
        string $titulli,
        string $description,
        string $lokacioni,
        int $kategoriaId
    ): bool {
        return $this->service->editReport(
            $id,
            $citizenId,
            $titulli,
            $description,
            $lokacioni,
            $kategoriaId
        );
    }

    public function deleteReport(
        int $id,
        int $citizenId
    ): bool {
        return $this->service->deleteReport(
            $id,
            $citizenId
        );
    }

    public function filterReports(
        int $citizenId,
        ?int $kategoriaId = null,
        ?string $statusi = null
    ): array {
        return $this->service->filterReports(
            $citizenId,
            $kategoriaId,
            $statusi
        );
    }

    public function listCategories(): array {
        return $this->kategoriaService->getCategories();
    }
}
