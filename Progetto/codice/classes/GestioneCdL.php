<?php
    require_once "GestioneCarrieraStudente.php";
class GestioneCdL {
    public static function trovaDatiCdL(string $cdl): array{
        $read = file_get_contents(__DIR__."/../config/Corsi.json");
        $corsi = json_decode($read, true);
        return $corsi[$cdl];
    }
    public static function trovaEmailLaureandi(string $cdl, array $matricole) : array {
        if(empty($matricole)) {
            $read = file_get_contents(__DIR__."/../sessioni/$cdl.json");
            return json_decode($read, true);
        }
        $email = [];

        foreach($matricole as $matricola){
            $email[$matricola] = GestioneCarrieraStudente::restituisciAnagraficaStudente($matricola)["email_ate"];
        }
        return $email;
    }
}