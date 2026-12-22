<?php

namespace Application\Services;

require_once __DIR__ . '/../../domain/entities/Raporti.php';
require_once __DIR__ . '/../../domain/entities/ReportStatus.php';
require_once __DIR__ . '/../../domain/entities/ReportCollection.php';
require_once __DIR__ . '/../../domain/repositories/ReportRepository.php';
require_once __DIR__ . '/PhotoUploadService.php';
require_once __DIR__ . '/KategoriaService.php';

use Domain\Entities\Raporti;
use Domain\Entities\ReportStatus;
use Domain\Entities\ReportCollection;
use Domain\Repositories\ReportRepository;
use InvalidArgumentException;
use RuntimeException;

class ReportService
{
    private ReportRepository $repository;
    private PhotoUploadService $photoService;
    private KategoriaService $kategoriaService;

    public function __construct(
        ReportRepository $repository,
        PhotoUploadService $photoService,
        KategoriaService $kategoriaService
    ) {
        $this->repository = $repository;
        $this->photoService = $photoService;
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
        if (
            trim($titulli) === '' ||
            trim($description) === '' ||
            trim($lokacioni) === ''
        ) {
            throw new InvalidArgumentException(
                "Te dhenat e raportimit jane te detyrueshme."
            );
        }

        if ($citizenId <= 0 || $kategoriaId <= 0) {
            throw new InvalidArgumentException(
                "ID e qytetarit ose kategorise eshte e pavlefshme."
            );
        }

        if ($this->kategoriaService->getCategory($kategoriaId) === null) {
            throw new InvalidArgumentException(
                "Kategoria nuk ekziston."
            );
        }

        $fileName = $this->photoService->store($photo);

        try {
            $raporti = new Raporti(
                trim($titulli),
                trim($description),
                trim($lokacioni),
                $citizenId,
                $kategoriaId,
                $fileName
            );

            return $this->repository->save($raporti);

        } catch (\Throwable $e) {
            $this->photoService->remove($fileName);
            throw $e;
        }
    }

    public function getCitizenReports(int $citizenId): array
    {
        return $this->repository->findByCitizen($citizenId);
    }

    public function getReport(int $id, int $citizenId): Raporti
    {
        $raporti = $this->repository->findById($id);

        if ($raporti === null) {
            throw new RuntimeException(
                "Raportimi nuk ekziston."
            );
        }

        if ($raporti->getCitizenId() !== $citizenId) {
            throw new RuntimeException(
                "Nuk keni autorizim per kete raportim."
            );
        }

        return $raporti;
    }

    public function deleteReport(int $id, int $citizenId): bool
    {
        $raporti = $this->getReport($id, $citizenId);

        if ($raporti->getStatusi() !== ReportStatus::PENDING) {
            throw new RuntimeException(
                "Ky raportim nuk mund te fshihet."
            );
        }

        $deleted = $this->repository->delete($id);

        if ($deleted && $raporti->getPhoto() !== null) {
            $this->photoService->remove($raporti->getPhoto());
        }

        return $deleted;
    }

    public function editReport(
        int $id,
        int $citizenId,
        string $titulli,
        string $description,
        string $lokacioni,
        int $kategoriaId
    ): bool {
        $raporti = $this->getReport($id, $citizenId);

        if ($raporti->getStatusi() !== ReportStatus::PENDING) {
            throw new RuntimeException(
                "Ky raportim nuk mund te modifikohet."
            );
        }

        if (
            trim($titulli) === '' ||
            trim($description) === '' ||
            trim($lokacioni) === '' ||
            $kategoriaId <= 0
        ) {
            throw new InvalidArgumentException(
                "Te dhenat e raportimit jane te pavlefshme."
            );
        }

        if ($this->kategoriaService->getCategory($kategoriaId) === null) {
            throw new InvalidArgumentException(
                "Kategoria nuk ekziston."
            );
        }

        $raporti->editDetails(
            trim($titulli),
            trim($description),
            trim($lokacioni),
            $kategoriaId
        );

        return $this->repository->update($raporti);
    }

    public function filterReports(
        int $citizenId,
        ?int $kategoriaId = null,
        ?string $statusi = null
    ): array {
        $collection = new ReportCollection(
            $this->getCitizenReports($citizenId)
        );

        return $collection->filter($kategoriaId, $statusi);
    }

    public function updateReportStatus(
        int $id,
        string $statusiRi
    ): bool {
        $raporti = $this->repository->findById($id);

        if ($raporti === null) {
            throw new RuntimeException(
                "Raportimi nuk ekziston."
            );
        }

        $kalimet = [
            ReportStatus::PENDING => [
                ReportStatus::APPROVED,
                ReportStatus::REJECTED
            ],
            ReportStatus::APPROVED => [
                ReportStatus::ASSIGNED
            ],
            ReportStatus::ASSIGNED => [
                ReportStatus::IN_PROGRESS
            ],
            ReportStatus::IN_PROGRESS => [
                ReportStatus::RESOLVED
            ],
            ReportStatus::RESOLVED => [
                ReportStatus::CLOSED
            ]
        ];

        $statusiAktual = $raporti->getStatusi();

        if (!in_array(
            $statusiRi,
            $kalimet[$statusiAktual] ?? [],
            true
        )) {
            throw new RuntimeException(
                "Kalimi ne kete status nuk lejohet."
            );
        }

        $raporti->setStatusi($statusiRi);

        return $this->repository->update($raporti);
    }
}