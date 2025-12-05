<?php

class GestioneCarrieraStudente{
    public static function restituisciAnagraficaStudente(string $matricola) : array {
        $read = file_get_contents(__DIR__."/../jsons/".$matricola."_anagrafica.json");
        $anagrafica = json_decode($read, true);
        return $anagrafica["Entries"]["Entry"];
    }

    public static function restituisciCarrieraStudente(string $matricola): array{
        $read = file_get_contents(__DIR__."/../jsons/".$matricola."_esami.json");
        $carriera = json_decode($read, true);
        return $carriera["Esami"]["Esame"];
    }

}