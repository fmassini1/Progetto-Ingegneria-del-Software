<?php
function apriProspetto(string $cdl): void {
header("Location: http://laureandosi2.local/prospetti/$cdl/$cdl.pdf");
exit;
}
?>
<!doctype html>
<html>
<head>
    <title>Laureandosi - Progetto ISW</title>
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<main>
    <h2>Gestione Prospetti di Laurea</h2>
    <form action="" method="post" name="laureandosi" id="laureandosi">
        <div class="left">
            <div class="cdl">
                <label for="cdl">Cdl:</label>
                <select name="cdl" id="cdl" required>
                    <option value="" disabled selected>Seleziona un CdL</option>
                    <?php
                    // carica il file JSON e lo converte in un array associativo
                    $jsonData = file_get_contents("config/Corsi.json");
                    $corsi = json_decode($jsonData, true);

                    // controlla se la decodifica ha avuto successo
                    if ($corsi) {
                        foreach ($corsi as $nomeCorso => $dettagli) {
                            echo "<option value=\"$nomeCorso\">$nomeCorso</option>";
                        }
                    } else {
                        echo "<option>Errore nel caricamento dei corsi</option>";
                    }
                    ?>
                </select>
            </div>
            <div class="dataLaurea">
                <label for="dataLaurea">Data Laurea:</label>
                <input type="date" name="dataLaurea" id="dataLaurea"/>
            </div>
        </div>
        <div class="center">
            <div class="matricole">
                <label for="matricole">Matricole:</label>
                <textarea name="matricole" id="matricole"></textarea>
            </div>
        </div>
        <div class="right">
            <input type="submit" name="creaProspetti" id="creaProspetti" value="Crea Prospetti"/>
            <input type="submit" name="apriProspetti" id="apriProspetti" value="apri prospetti"/>
            <input type="submit" name="inviaProspetti" id="inviaProspetti" value="Invia Prospetti"/>
            <span class="message" id="message">
                        <?php

                        require_once "./classes/GeneraProspetti.php";
                        require_once "./classes/InviaProspetti.php";

                        if (isset($_POST["creaProspetti"])) {
                            // prende i dati dal form
                            $cdL = $_POST["cdl"]; //
                            $data = $_POST["dataLaurea"];

                            // pulisce e trasforma le matricole in un array
                            $matricole = preg_split("/[\s,]+/", trim($_POST["matricole"]));

                            GeneraProspetti::generaLaureandi($matricole, $cdL, $data);

                            echo "Prospetti Creati.";
                        }

                        if (isset($_POST["apriProspetti"])) {
                            $cdL = $_POST["cdl"];
                            apriProspetto($cdL);
                        }

                        if (isset($_POST["inviaProspetti"])) {

                            $cdL = $_POST["cdl"];
                            $matricole = array_filter(preg_split("/[\s,]+/", trim($_POST["matricole"])));

                            InviaProspetti::inviaProspettiLaureandi($cdL, $matricole);
                        }
                        ?>
                    </span>
        </div>
    </form>
</main>
<a id="UnitTest" href="UnitTest.php" style="color=white">Unit Tests</a>
</body>
</html>
