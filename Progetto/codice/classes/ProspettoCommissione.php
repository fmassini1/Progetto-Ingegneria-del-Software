<?php
    require_once "ProspettoLaureando.php";

class ProspettoCommissione{
    public static function creaProspetto($laureandi, $cdL, $data): void{
        $prospetto = new FPDF();
        $prospetto->SetFont('Arial', '', 10);
        $prospetto->AddPage();
        $prospetto->Cell(200,8,"$cdL",0,1,"C");
        $prospetto->Cell(200, 8, "LAUREANDOSI 2 - Progettazione: Federico Massini", 0, 1, "C");
        $prospetto->Cell(200, 8, "LISTA LAUREANDI", 0, 1, "C");
        $prospetto->SetFont('Arial', '', 10);
        $prospetto->Cell(47, 6, "COGNOME", 1, 0, "C");
        $prospetto->Cell(47, 6, "NOME", 1, 0, "C");
        $prospetto->Cell(47, 6, "CDL", 1, 0, "C");
        $prospetto->Cell(47, 6, "VOTO LAUREA", 1, 0, "C");
        $prospetto->SetFont('Arial', '', 8);

        foreach ($laureandi as $laureando){ //riempie la tabella della lista dei laureandi
            $prospetto->Ln();
            $prospetto->Cell(47,5, $laureando->getNome(), 1, 0, "C");
            $prospetto->Cell(47,5, $laureando->getCognome(), 1, 0, "C");
            $prospetto->Cell(47,5, "", 1, 0, "C");
            $prospetto->Cell(47,5, "   /110", 1, 0, "C");
        }
        //fine prima pagina
        foreach ($laureandi as $laureando){ //concateno le pagine dei singoli prospetti + simulazione voto

            ProspettoLaureando::generaProspetto($laureando, $cdL, $data, $prospetto);
            $prospetto->Ln();
            $prospetto->Ln(3);
            $prospetto->Cell(190,6,"SIMULAZIONE DI VOTO DI LAUREA", 1,1,"C");
            $datiCdL = GestioneCdL::trovaDatiCdL($cdL);
            $M = $laureando->CalcolaMediaPesata();
            $CFU = $laureando->CalcolaCfuMedia();

            $Tmin = $datiCdL["Tmin"];
            $Tmax = $datiCdL["Tmax"];
            $Tstep = $datiCdL["Tstep"];
            $Cmin = $datiCdL["Cmin"];
            $Cmax = $datiCdL["Cmax"];
            $Cstep = $datiCdL["Cstep"];

            //seleziona i parametri non nulli per fare la simulazione
            $min = ($Tmin == 0) ? $Cmin : $Tmin;
            $max = ($Tmin == 0) ? $Cmax : $Tmax;
            $step = ($Tmin == 0) ? $Cstep : $Tstep;
            $label = ($Tmin == 0) ? "VOTO COMMISSIONE (C)" : "VOTO TESI (T)";

            //seleziona il messaggio in base alla formula
            if ($cdL === "T. Ing. Informatica"||
                $cdL === "M. Computer Engineering" ||
                $cdL === "M. Artificial Intelligence and Data Engineering") {
                $messaggio = "VOTO DI LAUREA FINALE: scegli voto commissione, prendi il corrispondente voto di laurea e somma il voto di tesi tra 1 e 3, quindi arrotonda";
            }  elseif ($Tmin == 0){
                $messaggio = "VOTO DI LAUREA FINALE: scegli voto commissione, prendi il corrispondente voto di laurea ed arrotonda";
            }   else {
                $messaggio = "VOTO DI LAUREA FINALE: scegli voto di tesi, prendi il corrispondente voto di laurea ed arrotonda";
            }

            $parametro = ($Tmin == 0) ? 'C' : 'T';

            $C = 0;
            $T = 0;

            $valoriTotali = ($max - $min) / $step + 1; //numero totali di valori da stampare
            $half = ceil($valoriTotali / 2); // punto di divisione se ci sono piu di 10 valori
            $width = ($valoriTotali > 10) ? 47.5 : 95; // se ci sono piu di 10 valori faccio 2 colonne

            //intestazione colonne
            for ($i = ($valoriTotali > 10) ? 0 : 1; $i < 2; $i++){
                $prospetto->Cell($width, 6, $label, 1, 0, "C");
                $prospetto->Cell($width, 6, "VOTO LAUREA", 1 , 0, "C");
            }

            $Y = $prospetto->GetY() + 6; //altezza della prima riga
            $Ybottom = 0; //coordinata della riga piu bassa

            $counter = 0; //contatore delle righe stampate

            for ($value = $min; $value <= $max; $value += $step){
                $$parametro = $value; // creazione variabile dinamica $c o $t
                //se ci sono piu di 10 valori e si è superata la metà, sposta nella colonna di destra
                if ($valoriTotali>10 && $counter >= $half){
                    $prospetto->SetXY(105, $Y);
                    $Y += 6;
                } else {
                    $prospetto->Ln();
                    $Ybottom = $prospetto->GetY();
                }

                //stampa il valore della commmissione
                $prospetto->Cell($width, 6, number_format($value, 0, ',',''), 1, 0, "C");
                //calcola il voto laurea
                $votoLaurea = round(eval("return " . $datiCdL["Formula"] . ";"), 3);
                //stampa il voto laurea
                $prospetto->Cell($width, 6, $votoLaurea, 1, 0, "C");
                $counter++;
            }
            //riposiziona alla riga piu bassa per il messaggio finale
            $prospetto->SetY($Ybottom);
            $prospetto->Ln(13);
            $prospetto->MultiCell(190,5,$messaggio);
        }
        $prospetto->Output(__DIR__."/../prospetti/$cdL/$cdL.pdf",'F');
    }
}