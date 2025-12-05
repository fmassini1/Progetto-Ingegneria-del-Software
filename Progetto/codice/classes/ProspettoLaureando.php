<?php
    require_once "Laureando.php";
    require_once "LaureandoIngInf.php";
    require_once "GestioneCdL.php";

    require "lib/fpdf184/fpdf.php";
class ProspettoLaureando{
    public static function generaProspetto($laureando, $cdL, $data, $prospetto): FPDF{
        $daConcatenare = true;
        if ($prospetto === null){
            $daConcatenare = false;
            $prospetto = new FPDF();
        }

        $datiCdL = GestioneCdL::trovaDatiCdL($cdL);
        $prospetto->AddPage();
        $prospetto->SetFont('Arial', '', 12);
        $prospetto->Cell(200, 8, "$cdL", 0, 1, 'C');
        $prospetto->Cell(200, 2, "CARRIERA E SIMULAZIONE DEL VOTO DI LAUREA", 0, 1, 'C');
        $prospetto->Ln();
        $prospetto->SetFont('Arial', '', 10);
        $prospetto->Cell(50, 5, "Matricola:", "LT");
        $prospetto->Cell(140, 5, $laureando->getMatricola(), "RT");
        $prospetto->Ln();
        $prospetto->Cell(50, 5, "Nome:", "L");
        $prospetto->Cell(140, 5, $laureando->getNome(), "R");
        $prospetto->Ln();
        $prospetto->Cell(50, 5, "Cognome:", "L");
        $prospetto->Cell(140, 5, $laureando->getCognome(), "R");
        $prospetto->Ln();
        $prospetto->Cell(50, 5, "Email:", "L");
        $prospetto->Cell(140, 5, $laureando->getEmail(), "R");
        $prospetto->Ln();
        if($laureando instanceof LaureandoIngInf){
            $prospetto->Cell(50, 5, "Data:", "L");
            $prospetto->Cell(140, 5, $data, "R");
            $prospetto->Ln();
            $prospetto->Cell(50, 5, "Bonus:", "LB");
            $prospetto->Cell(140, 5, $laureando->calcolaBonus() ? "SI" : "NO", "RB");
        } else{
            $prospetto->Cell(50, 5, "Data:", "LB");
            $prospetto->Cell(140, 5, $data, "RB");
        }
        $prospetto->Ln(7);
        $prospetto->SetFont('Arial','',10);
        if($laureando instanceof LaureandoIngInf)
            $prospetto->Cell(150,6,"ESAME", 1, 0, "C");
        else
            $prospetto->Cell(160, 6, "ESAME", 1, 0, "C");
        $prospetto->Cell(10, 6, "CFU", 1, 0, "C");
        $prospetto->Cell(10, 6, "VOT", 1, 0, "C");
        $prospetto->Cell(10, 6, "MED", 1, 0, "C");
        if ($laureando instanceof LaureandoIngInf)
            $prospetto->Cell(10,6,"INF", 1, 0, "C");
        $prospetto->Ln();

        $prospetto->SetFont('Arial', '',8);
        $esami = $laureando->getEsami();
        if($laureando instanceof LaureandoIngInf){
            foreach ($esami as $esame){
                $prospetto->Cell(150, 4, $esame->getNome(), 1);
                $prospetto->Cell(10, 4, $esame->getCfu(), 1, 0, "C");
                $prospetto->Cell(10, 4, $esame->getVoto(), 1, 0, "C");
                $prospetto->Cell(10, 4, $esame->isFaMedia() ? "X" : " ", 1, 0, "C");
                $prospetto->Cell(10, 4, $esame->isInf() ? "X" : " ", 1, 0, "C");
                $prospetto->Ln();
            }
        } else {
            foreach ($esami as $esame) {
                $prospetto->Cell(160, 4, $esame->getNome(), 1);
                $prospetto->Cell(10, 4, $esame->getCfu(), 1, 0, "C");
                $prospetto->Cell(10, 4, $esame->getVoto(), 1, 0, "C");
                $prospetto->Cell(10, 4, $esame->isFaMedia() ? "X" : " ", 1, 0, "C");
                $prospetto->Ln();
            }
        }
        $prospetto->Ln(4);
        $prospetto->SetFont('Arial', '', 10);
        $prospetto->Cell(80, 5, "Media Pesata (M):", "LT");
        $prospetto->Cell(110, 5, round($laureando->CalcolaMediaPesata(), 3), "TR");
        $prospetto->Ln();
        $prospetto->Cell(80, 5, "Crediti che fanno media (CFU):", "L");
        $prospetto->Cell(110, 5, $laureando->CalcolaCfuMedia(), "R");
        $prospetto->Ln();
        $prospetto->Cell(80, 5, "Crediti curriculari conseguiti:", "L");
        $prospetto->Cell(110, 5, $laureando->CalcolaCfuConseguiti()."/".$datiCdL["CFUTot"], "R");
        $prospetto->Ln();
        if($laureando instanceof LaureandoIngInf){
            $prospetto->Cell(80, 5, "Voto di Tesi(T):", "L");
            $prospetto->Cell(110, 5, "0", "R");
            $prospetto->Ln();
            $prospetto->Cell(80, 5, "Formula calcolo voto di laurea:", "L");
            $prospetto->Cell(110, 5, str_replace("$", "", $datiCdL["Formula"]), "R");
            $prospetto->Ln();
        }
        else
        {
            $prospetto->Cell(80, 5, "Formula calcolo voto di laurea:", "LB");
            $prospetto->Cell(110, 5, str_replace("$", "", $datiCdL["Formula"]), "RB");
        }

        if($laureando instanceof LaureandoIngInf){
            $prospetto->Cell(80, 5, "Media pesata esami INF:", "LB");
            $prospetto->Cell(110, 5, round($laureando->calcolaMediaPesataInf(), 3), "RB");
        }
        if(!$daConcatenare){
            $matricola = $laureando->getMatricola();
            $prospetto->Output(__DIR__."/../prospetti/$cdL/$matricola.pdf", 'F');
        }
        return $prospetto;
    }
}