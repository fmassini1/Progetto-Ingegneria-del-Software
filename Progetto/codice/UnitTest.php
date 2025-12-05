<?php

require_once "classes/Laureando.php";
require_once "classes/LaureandoIngInf.php";

class UnitTest
{
    public $input;
    public $expectedOutput;
    public $functionToExecute;
    public $actualOutput;

    public function __construct($input, $expectedOutput, $functionToExecute)
    {
        $this->input = $input;
        $this->expectedOutput = $expectedOutput;
        $this->functionToExecute = $functionToExecute;

        echo "Input: " . json_encode($this->input) . " |  Output atteso: " . json_encode(
                $this->expectedOutput
            ) . "<br>";
    }

    public function execute($printSuccess = true)
    {
        $this->actualOutput = call_user_func($this->functionToExecute, $this->input);

        if (!$printSuccess) return;

        $success = ($this->actualOutput === $this->expectedOutput);
        echo "Output: " . json_encode(
                $this->actualOutput
            );
        echo '<p style="color: ' . ($success ? 'green' : 'red') . ';">';
        echo $success ? "Success" : "Fail";
        echo '</p>';
        echo "<br>";
    }
}


?>

<html>
<head>
    <title>Unit Tests</title>
</head>
<body>
<h1>Unit Tests</h1><br>


<h3>Calcolo del bonus</h3>
<?php

function testCalcolaBonus($dati)
{
    $laureando = new LaureandoIngInf($dati["matricola"], $dati["dataLaurea"]);
    return $laureando->calcolaBonus();
}

$test = new UnitTest(
    array("matricola" => "123456", "dataLaurea" => "2020-01-01"), true, 'testCalcolaBonus');
$test->execute();

$test = new UnitTest(
    array("matricola" => "123456", "dataLaurea" => "2023-01-01"), false, 'testCalcolaBonus');
$test->execute();

$test = new UnitTest(
    array("matricola" => "345678", "dataLaurea" => "2020-01-01"), true, 'testCalcolaBonus');
$test->execute();

$test = new UnitTest(
    array("matricola" => "345678", "dataLaurea" => "2025-01-01"), false, 'testCalcolaBonus');
$test->execute();

?>
<br>


<h3>Calcolo della media pesata degli esami informatici</h3>

<?php

function testMediaPesataEsamiInf($dati)
{
    $laureando = new LaureandoIngInf($dati["matricola"], $dati["dataLaurea"]);
    $laureando->applicaBonus();
    return round($laureando->calcolaMediaPesataInf(), 3);
}

$test = new UnitTest(
    array("matricola" => "123456", "dataLaurea" => "2020-01-01"), 23.667, 'testMediaPesataEsamiInf');
$test->execute();

$test = new UnitTest(
    array("matricola" => "123456", "dataLaurea" => "2023-01-01"), 23.667, 'testMediaPesataEsamiInf');
$test->execute();

$test = new UnitTest(
    array("matricola" => "345678", "dataLaurea" => "2020-01-01"), 25.75, 'testMediaPesataEsamiInf');
$test->execute();

$test = new UnitTest(
    array("matricola" => "345678", "dataLaurea" => "2025-01-01"), 25.75, 'testMediaPesataEsamiInf');
$test->execute();

?>


<h3>Calcolo della media pesata</h3>
<?php

function testMediaPesata($dati)
{
    if ($dati["cdl"] != "T. Ing. Informatica") {
        $laureando = new Laureando($dati["matricola"]);
    } else {
        $laureando = new LaureandoIngInf($dati["matricola"], $dati["dataLaurea"]);
        $laureando->applicaBonus();
    }
    return round($laureando->CalcolaMediaPesata(), 3);
}

$test = new UnitTest(
    array("matricola" => "123456", "cdl" => "T. Ing. Informatica", "dataLaurea" => "2023-01-01"), 23.655, 'testMediaPesata');
$test->execute();

$test = new UnitTest(
    array("matricola" => "234567", "cdl" => "M. Ing. Elettronica", "dataLaurea" => "2023-01-01"), 24.559, 'testMediaPesata');
$test->execute();

$test = new UnitTest(
    array("matricola" => "345678", "cdl" => "T. Ing. Informatica", "dataLaurea" => "2023-01-01"), 25.564, 'testMediaPesata');
$test->execute();

$test = new UnitTest(
    array("matricola" => "456789", "cdl" => "M. Ing. delle Telecomunicazioni", "dataLaurea" => "2023-01-01"), 29.905999999999999, 'testMediaPesata');
$test->execute();

$test = new UnitTest(
    array("matricola" => "567890", "cdl" => "M. Cybersecurity", "dataLaurea" => "2023-01-01"), 24.882, 'testMediaPesata');
$test->execute();

?>


<h3>Calcolo della media pesata degli ingegneri informatici in base al bonus</h3>
<?php

function testMediaPesataInf($dati)
{
    $laureando = new LaureandoIngInf($dati["matricola"], $dati["dataLaurea"]);
    $laureando->applicaBonus();
    return round($laureando->CalcolaMediaPesata(), 3);
}

$test = new UnitTest(
    array("matricola" => "123456", "cdl" => "T. Ing. Informatica", "dataLaurea" => "2023-01-01"), 23.655, 'testMediaPesataInf');
$test->execute();

$test = new UnitTest(
    array("matricola" => "123456", "cdl" => "T. Ing. Informatica", "dataLaurea" => "2020-01-01"), 23.909, 'testMediaPesataInf');
$test->execute();

$test = new UnitTest(
    array("matricola" => "345678", "cdl" => "T. Ing. Informatica", "dataLaurea" => "2020-01-01"), 25.564, 'testMediaPesataInf');
$test->execute();

$test = new UnitTest(
    array("matricola" => "345678", "cdl" => "T. Ing. Informatica", "dataLaurea" => "2025-01-01"), 25.172, 'testMediaPesataInf');
$test->execute();

?>


<h3>Calcolo dei CFU che fanno media</h3>
<?php

function testCfuMedia($dati)
{
    if ($dati["cdl"] != "T. Ing. Informatica") {
        $laureando = new Laureando($dati["matricola"]);
    } else {
        $laureando = new LaureandoIngInf($dati["matricola"], $dati["dataLaurea"]);
        $laureando->applicaBonus();
    }

    return $laureando->CalcolaCfuMedia();
}

$test = new UnitTest(
    array("matricola" => "123456", "cdl" => "T. Ing. Informatica", "dataLaurea" => "2020-01-01"), 165, 'testCfuMedia');
$test->execute();

$test = new UnitTest(
    array("matricola" => "123456", "cdl" => "T. Ing. Informatica", "dataLaurea" => "2023-01-01"), 174, 'testCfuMedia');
$test->execute();

$test = new UnitTest(
    array("matricola" => "234567", "cdl" => "M. Ing. Elettronica", "dataLaurea" => "2023-01-01"), 102, 'testCfuMedia');
$test->execute();

$test = new UnitTest(
    array("matricola" => "345678", "cdl" => "T. Ing. Informatica", "dataLaurea" => "2020-01-01"), 165, 'testCfuMedia');
$test->execute();

$test = new UnitTest(
    array("matricola" => "345678", "cdl" => "T. Ing. Informatica", "dataLaurea" => "2025-01-01"), 174, 'testCfuMedia');
$test->execute();

$test = new UnitTest(
    array("matricola" => "456789", "cdl" => "M. Ing. delle Telecomunicazioni", "dataLaurea" => "2023-01-01"), 96, 'testCfuMedia');
$test->execute();

$test = new UnitTest(
    array("matricola" => "567890", "cdl" => "M. Cybersecurity", "dataLaurea" => "2023-01-01"), 102, 'testCfuMedia');
$test->execute();

?>


<h3>Calcolo dei CFU conseguiti</h3>
<?php

function testCfuConseguiti($dati)
{
    if ($dati["cdl"] != "T. Ing. Informatica") {
        $laureando = new Laureando($dati["matricola"]);
    } else {
        $laureando = new LaureandoIngInf($dati["matricola"], $dati["dataLaurea"]);
        $laureando->applicaBonus();
    }

    return $laureando->CalcolaCfuConseguiti();
}

$test = new UnitTest(
    array("matricola" => "123456", "cdl" => "T. Ing. Informatica", "dataLaurea" => "2023-01-01"), 177, 'testCfuConseguiti');
$test->execute();

$test = new UnitTest(
    array("matricola" => "234567", "cdl" => "M. Ing. Elettronica", "dataLaurea" => "2023-01-01"), 102, 'testCfuConseguiti');
$test->execute();

$test = new UnitTest(
    array("matricola" => "345678", "cdl" => "T. Ing. Informatica", "dataLaurea" => "2023-01-01"), 177, 'testCfuConseguiti');
$test->execute();

$test = new UnitTest(
    array("matricola" => "456789", "cdl" => "M. Ing. delle Telecomunicazioni", "dataLaurea" => "2023-01-01"), 96, 'testCfuConseguiti');
$test->execute();

$test = new UnitTest(
    array("matricola" => "567890", "cdl" => "M. Cybersecurity", "dataLaurea" => "2023-01-01"), 120, 'testCfuConseguiti');
$test->execute();

?>


</body>
</html>
