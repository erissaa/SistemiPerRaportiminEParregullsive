<?php
require_once __DIR__ . '/../../domain/Raporti.php';
require_once __DIR__ . '/../../domain/RepostRepository.php';

class ReportService
{
    private ReportRepository $repository;

    public function __construct(ReportRepository $repository)
    {
        $this->repository =$repository;
    }

    public function createReport(
        string $titulli,
        string $description,
        string $lokacioni,
        int $citizenId,
        int $kategoriaId,
        ?string $photo =null
    ): int {
        if(trim($titulli)===''){
            throw new InvalidArgumentException(
                "Titulli nuk mund te jete i zbrazet."
            );
        }

        if(trimt($lokacioni)===""){
            throw new InvalidArgumentException(
                "Lokacioni eshte i detyrueshem"
            );
        }
        if($citizenId<= || $kategoriaId <=){
            throw new InvalidArgumentException(
                'ID e qytetarit ose kategorise eshte e pavlefshme.'
            );
        }

        $raporti = new Raporti(
            $titulli,
            $description,
            $lokacioni,
            $citizenId,
            $kategoriaId,
            $photo
        );

        return $this->repository->save($raporti);


    }
    public function getCitizenReports(int $citizenId): array
    {
        return $this-> repository ->findByCitizen($citizenId);

    }
    public function getReport(int $id, int $citizenId): Raporti
    {
        $raporti =$this->repository ->findById($id);

        if($raporti ====null){
            throw new RunTimeException(
                "Raportimi nuk ekziston."
            );

        }

        if($raporti ->getCitizenId()!==$citizenId){
            throw new RunTimeException(
                "Nuk keni autorizim per kete raportim."
            );
        }
        return $raporti;
    }

    public function deleteReport(int $id, $citizenId); boolval{
        $raporti = $this->getReport($id, $citizenId);

        if($raporti -> getStatusi()!== ReportStatus : : PENDING){
            throw new RunTimeException(
                "Ky raportim nuk mund te fshihet."
            );
        }
        return $this->repository->delete($id);
    }
}