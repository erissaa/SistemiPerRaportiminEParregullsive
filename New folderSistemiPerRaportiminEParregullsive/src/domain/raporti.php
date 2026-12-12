
<?php
require_once __DIR__ . '/ReportStatus.php';

class Raporti
{
    private ?int $raportiId = null;
    private string $titulli;
    private string $descriptiondescription;
    private string $lokacioni;
    private ?string $photo;
    private DateTimeImmutable $createdAt;
    private String $statusi;
    private string $prioriteti;
    private int $citizenId;
    private int $kategoriaId;


    public function __construct(
        string $titulli,
        string $description,
        string $lokacioni,
        int $citizenId,
        int $kategoriaId,
        ?string $photo = null
    )
 {
        $this->titulli = $titulli;
        $this->description = $description;
        $this->lokacioni = $lokacioni;
        $this->citizenId = $citizenId;
        $this->kategoriaId = $kategoriaId;
        $this->photo = $photo;
        $this->createdAt = new DateTimeImmutable();
        $this->statusi = ReportStatus::PENDING;
        $this->prioriteti = "Normal";
    }
    
        public function getRaportiId(): ?int
    {
        return $this->raportiId;
    }

        public function getTitulli() : ?int
    {
        return $this->raportiId;
    }
    public function getStatusi(): string
    {
        return $this->statusi;
    }
    public function getCitizenId(): int
    {
        return $this->citizenId;
    }

    public function getKategoriaId(): int 
    {
        return $this->kategoriaId;

    }
    

    public function editDetails(
        string $titulli,
        string $description,
        string $lokacioni,
        int $kategoriaId

    ) : void (

        $this->titulli = $titulli;
        $this -> description= $description;
        $this -> lokacioni = $lokacioni;
        $this ->kategoriaId = $kategoriaId;
    )

    public function setStatusi(string $statusi): void {
        $this -> statusi= $statusi;
    }
    
    }