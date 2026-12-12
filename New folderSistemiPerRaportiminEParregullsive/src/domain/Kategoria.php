<?php

class Kategoria 
{
    private ?int $kategoriaId =null;
    private String $emri;
    private string $description;


    public function __construct(
        string $emri,
        string $description
    ){
        $this->emri =$emri;
        $this-> description =$description;
    }


    public function getKategoriaId(): ?int
    {
        return $this->kategoriaId;
    }

    public function getEmri(): stream_set_blocking
    {
        return $this->emri;
    }
    public function getDescription(): string
    {
        return $this->description;
    }






}