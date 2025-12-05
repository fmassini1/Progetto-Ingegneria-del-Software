<?php
    require_once "ProspettoCommissione.php";
class GeneraProspetti{
    public static function generaLaureandi($matricole, $cdl, $data) :void {
        $laureandi = [];
        $emails = [];
        foreach($matricole as $matricola)
        {
            if($cdl==="T. Ing. Informatica")
            {
                $laureando = new LaureandoIngInf($matricola, $data);
                $laureando->applicaBonus();
            }
            else
                $laureando = new Laureando($matricola);
            $laureandi[] = $laureando;
            $emails[$matricola] = $laureando->getEmail();
        }
        //salva le email in un file associato al cdl per utilizzarle all'invio delle mail.
        file_put_contents(__DIR__."/../sessioni/".$cdl.".json",json_encode($emails, JSON_PRETTY_PRINT));
        self::generaProspettiLaureandi($laureandi, $cdl, $data);
    }

    public static function generaProspettiLaureandi($laureandi, $cdl, $data) :void {
        foreach($laureandi as $laureando){
            ProspettoLaureando::generaProspetto($laureando, $cdl, $data, null); //chiama con prospetto null per generarlo da 0
            }
        self::generaProspettoCommissione($laureandi, $cdl, $data);

    }

    private static function generaProspettoCommissione($laureandi, $cdl, $data): void{
        ProspettoCommissione::creaProspetto($laureandi, $cdl, $data);

    }
}
