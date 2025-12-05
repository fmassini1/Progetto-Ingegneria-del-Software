<?php
    require_once "Esame.php";
    require_once __DIR__ . '/GestioneCarrieraStudente.php';
class Laureando {
    private string $matricola;
    private array $esami;
    private string $email;
    private string $nome;
    private string $cognome;

    public function __construct($matricola){
        $this->matricola = $matricola;
        $anagrafica = GestioneCarrieraStudente::restituisciAnagraficaStudente($matricola);
        $this->nome = $anagrafica["nome"];
        $this->cognome = $anagrafica["cognome"];
        $this->email = $anagrafica["email_ate"];
        $carriera = GestioneCarrieraStudente::restituisciCarrieraStudente($matricola);
        $EsamiNonMedia = file_get_contents(__DIR__."/../config/EsamiNonMedia.json");
        $EsamiNonCdl = file_get_contents(__DIR__."/../config/EsamiNonCdl.json");

        foreach($carriera as $esame){
            if(is_array($esame["DATA_ESAME"])||in_array($esame["DES"], json_decode($EsamiNonCdl,true))) continue; //controllo se esame valido e se è del cdl
            if($esame["VOTO"]=="30 e lode"){
                $voto = 33;
            } elseif ($esame["VOTO"]===null){
                $voto = 0;
            } else {
                $voto = (int) $esame["VOTO"];
            }
            $faMedia = ((!in_array($esame["DES"], json_decode($EsamiNonMedia, true))&&$esame["SOVRAN_FLG"]===0)&&$voto!==0); //fa media se e solo se sono il voto esiste, non è sovrann. e non è negli esami che non fanno media

            $this->esami[] = new Esame(
                $esame["DES"],
                $voto,
                $esame["PESO"],
                $faMedia,
                false, //viene ricontrollato per LaureandoIngInf
                DateTime::createFromFormat("d/m/Y", $esame["DATA_ESAME"])
            );
        }
        usort($this->esami, function (Esame $a, Esame $b) { //funzione che ordina array
            return $a->getData() <=> $b->getData(); // ordinamento crescente
        });
    }
    public function CalcolaMediaPesata(): float {
        $media = 0;
        $totCFU = 0;
        foreach($this->esami as $esame){
            if($esame->isFaMedia()){
                $media += ($esame->getVoto()*$esame->getCfu());
                $totCFU += $esame->getCfu();
            }
        }
        return $media/$totCFU;
    }

    public function CalcolaCfuConseguiti(): int {
        $totCFU = 0;
        foreach ($this->esami as $esame){
            $totCFU += $esame->getCFU();
        }
        return $totCFU;
    }

    public function CalcolaCfuMedia() : int {
        $totCFU = 0;
        foreach($this->esami as $esame){
            if($esame->isFaMedia()){
                $totCFU += $esame->getCfu();
            }
        }
        return $totCFU;
    }
    //getters
    public function getMatricola(): string {
        return $this->matricola;
    }

    public function getEmail(): string{
        return $this->email;
    }
    public function getNome(): string{
        return $this->nome;
    }
    public function getCognome(): string{
        return $this->cognome;
    }
    public function getEsami(): array{
        return $this->esami;
    }
}