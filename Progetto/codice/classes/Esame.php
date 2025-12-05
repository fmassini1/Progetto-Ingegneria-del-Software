<?php


class Esame {
    private string $nome;
    private int $voto;
    private int $cfu;
    private bool $faMedia;
    private bool $inf;
    private DateTime $data;

    public function __construct(string $nome, int $voto, int $cfu, bool $famedia, bool $inf, DateTime $data){
        $this->nome= $nome;
        $this->voto = $voto;
        $this->cfu = $cfu;
        $this->faMedia = $famedia;
        $this->inf = $inf;
        $this->data = $data;
    }

    public function setFaMedia(bool $famedia): void
    {
        $this->faMedia = $famedia;
    }

    public function setInf(bool $inf): void
    {
        $this->inf = $inf;
    }

    public function getNome(): string
    {
        return $this->nome;
    }
    public function getVoto() : int {
        return $this->voto;
    }

    public function getCfu() : int {
        return $this->cfu;
    }

    public function isFaMedia() : bool {
        return $this->faMedia;
    }

    public function isInf() : bool {
        return $this->inf;
    }

    public function getData() : DateTime {
        return $this->data;
    }
}

