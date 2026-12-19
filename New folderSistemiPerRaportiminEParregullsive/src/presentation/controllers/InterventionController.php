<?php

namespace Presentation\Controllers;

require_once __DIR__ . '/../../application/services/InterventionService.php';

use Application\Services\InterventionService;
use Domain\Entities\Intervention;

class InterventionController
{
    private InterventionService $service;

    public function __construct(InterventionService $service)
    {
        $this->service = $service;
    }

    public function createIntervention(
        string $description,
        int $raportiId,
        int $departamentiId
    ): int {
        return $this->service->createIntervention(
            $description,
            $raportiId,
            $departamentiId
        );
    }

    public function viewIntervention(int $interventionId): Intervention
    {
        return $this->service->getIntervention($interventionId);
    }

    public function listByReport(int $raportiId): array
    {
        return $this->service->getInterventionsForReport($raportiId);
    }

    public function listByEmployee(int $employeeId): array
    {
        return $this->service->getInterventionsForEmployee($employeeId);
    }

    public function assignEmployee(
        int $interventionId,
        int $employeeId
    ): bool {
        return $this->service->assignEmployee(
            $interventionId,
            $employeeId
        );
    }

    public function startIntervention(int $interventionId): bool
    {
        return $this->service->startIntervention($interventionId);
    }

    public function completeIntervention(int $interventionId): bool
    {
        return $this->service->completeIntervention($interventionId);
    }
}
