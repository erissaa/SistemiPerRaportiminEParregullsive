<?php

namespace Application\Services;

require_once __DIR__ . '/../../domain/entities/Intervention.php';
require_once __DIR__ . '/../../domain/repositories/InterventionRepository.php';

use Domain\Entities\Intervention;
use Domain\Repositories\InterventionRepository;
use InvalidArgumentException;
use RuntimeException;

class InterventionService
{
    private InterventionRepository $interventionRepository;

    public function __construct(InterventionRepository $interventionRepository)
    {
        $this->interventionRepository = $interventionRepository;
    }

    public function createIntervention(
        string $description,
        int $raportiId,
        int $departamentiId
    ): int {
        if (trim($description) === '') {
            throw new InvalidArgumentException(
                "Pershkrimi i intervenimit eshte i detyrueshem."
            );
        }

        if ($raportiId <= 0 || $departamentiId <= 0) {
            throw new InvalidArgumentException(
                "ID e raportimit ose departamentit eshte e pavlefshme."
            );
        }

        return $this->interventionRepository->save(
            new Intervention($description, $raportiId, $departamentiId)
        );
    }

    public function getIntervention(int $interventionId): Intervention
    {
        $intervention = $this->interventionRepository->findById(
            $interventionId
        );

        if ($intervention === null) {
            throw new RuntimeException("Intervenimi nuk ekziston.");
        }

        return $intervention;
    }

    public function getInterventionsForReport(int $raportiId): array
    {
        if ($raportiId <= 0) {
            throw new InvalidArgumentException(
                "ID e raportimit eshte e pavlefshme."
            );
        }

        return $this->interventionRepository->findByReportId($raportiId);
    }

    public function getInterventionsForEmployee(int $employeeId): array
    {
        if ($employeeId <= 0) {
            throw new InvalidArgumentException(
                "ID e punonjesit eshte e pavlefshme."
            );
        }

        return $this->interventionRepository->findByEmployeeId($employeeId);
    }

    public function assignEmployee(
        int $interventionId,
        int $employeeId
    ): bool {
        if ($employeeId <= 0) {
            throw new InvalidArgumentException(
                "ID e punonjesit eshte e pavlefshme."
            );
        }

        $intervention = $this->getIntervention($interventionId);

        if (
            $intervention->getStatus() === Intervention::COMPLETED ||
            $intervention->getStatus() === Intervention::CANCELLED
        ) {
            throw new RuntimeException(
                "Punonjesi nuk mund te caktohet ne kete intervenim."
            );
        }

        $intervention->assignEmployee($employeeId);

        return $this->interventionRepository->update($intervention);
    }

    public function startIntervention(int $interventionId): bool
    {
        $intervention = $this->getIntervention($interventionId);

        if ($intervention->getEmployeeId() === null) {
            throw new RuntimeException(
                "Caktoni nje punonjes para fillimit te intervenimit."
            );
        }

        if ($intervention->getStatus() !== Intervention::PENDING) {
            throw new RuntimeException(
                "Mund te fillohen vetem intervenimet ne pritje."
            );
        }

        $intervention->setStatus(Intervention::IN_PROGRESS);

        return $this->interventionRepository->update($intervention);
    }

    public function completeIntervention(int $interventionId): bool
    {
        $intervention = $this->getIntervention($interventionId);

        if ($intervention->getStatus() !== Intervention::IN_PROGRESS) {
            throw new RuntimeException(
                "Mund te perfundohen vetem intervenimet ne progres."
            );
        }

        $intervention->complete();

        return $this->interventionRepository->update($intervention);
    }
}
