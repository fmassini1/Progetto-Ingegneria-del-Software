<?php

class LaureandoIngInf extends Laureando{
    private DateTime $dataImmatricolazione;
    private DateTime $dataLaurea;
    public function __construct($matricola, $data){
        parent::__construct($matricola); //chiamo costruttore laureando

        $this->dataImmatricolazione = DateTime::createFromFormat(
            "d/m/Y", GestioneCarrieraStudente::restituisciCarrieraStudente($matricola)[0]["INIZIO_CARRIERA"]
        );
        $this->dataLaurea = DateTime::createFromFormat(
            "Y-m-d", $data
        );
        $EsamiInf = file_get_contents(__DIR__."/../config/EsamiInf.json");
        foreach($this->getEsami() as $esame){
            $inf = (in_array($esame->getNome(), json_decode($EsamiInf, true)));
            $esame->setInf($inf);
        }
    }
    public function get_data_immatricolazione(): DateTime{
        return $this->dataImmatricolazione;
    }
    public function get_data_laurea(): DateTime{
        return $this->dataLaurea;
    }
    public function calcolaBonus(): bool{
        $dataLimite = clone $this->dataImmatricolazione;
        $dataLimite->modify('+4 years')->setDate($dataLimite->format('Y'),5,31);
        return $this->dataLaurea <=  $dataLimite;
    }
    public function calcolaMediaPesataInf(): float{
        $media = 0;
        $totCFU = 0;
        foreach($this->getEsami()as $esame){
            if($esame->isInf()){
                $media += ($esame->getVoto() * $esame->getCfu());
                $totCFU += $esame->getCfu();
            }
        }
        return $media/$totCFU;
    }

    public function applicaBonus(): void{
        if($this->calcolaBonus()){
            $peggiore = $this->getEsami()[0];
            foreach($this->getEsami() as $esame){
                if(!$esame->isFaMedia()) continue;
                // se voto piu basso aggiorno il peggiore
                if($esame->getVoto()<$peggiore->getVoto()){
                    $peggiore = $esame;
                }
                // se il voto è uguale scelgo quello con piu cfu
                elseif($esame->getVoto()==$peggiore->getVoto()&&$esame->getCfu()>$peggiore->getCfu()){
                    $peggiore = $esame;
                }
            }
            $peggiore->setFaMedia(false);
        }
    }

}