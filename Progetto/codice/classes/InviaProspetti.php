<?php
    require_once "GestioneCdL.php";

    use PHPMailer\PHPMailer\PHPMailer;
    use PHPMailer\PHPMailer\Exception;

    require_once __DIR__ . '/../lib/PHPMailer/src/Exception.php';
    require_once __DIR__ . '/../lib/PHPMailer/src/PHPMailer.php';
    require_once __DIR__ . '/../lib/PHPMailer/src/SMTP.php';
class InviaProspetti{
    public static function creaEmail($cdL) : PHPMailer{
        $messaggio = new PHPMailer();
        try{
            $messaggio->isSMTP();
            $messaggio->Host = "mixer.unipi.it";
            $messaggio->SMTPSecure = "tls";
            $messaggio->SMTPAuth = false;
            $messaggio->Port = 25;

            $messaggio->From = 'no-reply-laureandosi@ing.unipi.it';
            $messaggio->Subject = "Appello di laurea in $cdL- indicatori per il voto di laurea";
            $messaggio->isHTML(true); //setta messaggio in HTML
            $messaggio->Body = "<h1>Gentile laureando/laureanda,</h1>
                    <p>Allego un prospetto contenente: la sua carriera, gli indicatori e la formula che la commissione adopererà per
    determinare il voto di laurea.</p>
                    <p>La prego di prendere visione dei dati relativi agli esami.</p>
                    <p>Alcune spiegazioni:</p>
                    <li>gli esami che non hanno un voto in trentesimi, hanno voto nominale zero al posto di giudizio o idoneita', in
    quanto non contribuiscono al calcolo della media ma solo al numero di crediti curriculari;</li>
                    <li>gli esami che non fanno media (pur contribuendo ai crediti curriculari) non hanno la spunta nella colonna MED;</li>
                    <li>il voto di tesi (T) appare nominalmente a zero in quanto verra' determinato in sede di laurea, e va da 18 a 30</li>
                    <p>Cordiali saluti,
                    <br>Unit&agrave; Didattica DII</p>";

            return $messaggio;
        } catch (Exception $e){
            error_log("Errore nella creazione della mail: " . $e->getMessage());
            throw new Exception("Errore nella configurazione della mail.");
        }
    }

    public static function inviaProspettiLaureandi(string $cdL, array $matricole){
        try {
            $directory = __DIR__."/../prospetti/$cdL/";
            $indirizzi = GestioneCdL::trovaEmailLaureandi($cdL, $matricole);
            $totale = count($indirizzi);
            $index = 0;
            foreach ($indirizzi as $matricola => $indirizzo){
                $index++;
                try {
                    $email = self::creaEmail($cdL);
                    $filePath = "$directory/$matricola.pdf";

                    if(!file_exists($filePath)){
                        echo "Errore: File non trovato per matricola $matricola ($index/$totale).<br>";
                        continue;
                    }

                    $email->addAddress($indirizzo);
                    $email->addAttachment($filePath);

                    if(!$email->send()){
                        echo "Errore nell'invio del prospetto n. $index/$totale.<br>";
                        break;
                    }

                    echo "Inviato prospetto n. $index/$totale.<br>";

                } catch (Exception $e){
                    echo "Errore nell'invio del prospetto n. $index/$totale.<br>";
                    continue;
                }
            }

        } catch (Exception $e){
            echo "Errore nella gestione delle email<br>";
        }
    }
}