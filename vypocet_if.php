<?php
session_start();
$cislo1 = $_POST['cislo1'] ?? '';
$cislo2 = $_POST['cislo2'] ?? '';
$operace = $_POST['operace'] ??'';

$_SESSION ['cislo1_if'] = $cislo1;
$_SESSION ['cislo2_if'] = $cislo2;
$_SESSION ['operace_if'] = $operace;

if(!is_numeric (value: $cislo1) ||!is_numeric (value: $cislo2)){
    $_SESSION['chyba_if'] = "Zadej prosim platna cisla!";
    header(header: "Location: index.php");
    exit;
}
$cislo1 = floatval(value:$cislo1);
$cislo2 = floatval(value:$cislo2);

if ($operace == "+"){
    $vysledek = $cislo1 + $cislo2;
    $text = "Provadim scitani";
}
elseif ($operace == "-"){
    $vysledek = $cislo1 - $cislo2;
    $text = "Provadim odcitani";
}
elseif ($operace == "*"){
    $vysledek = $cislo1 * $cislo2;
    $text = "Provadim nasobeni";
}
elseif ($operace == "/"){
    if ($cislo2 == 0) {
        $_SESSION['chyba_if'] = "Deleni nulou neni mozne";
        header(header: "Location: index.php");
        exit;
    }
    $vysledek = $cislo1 / $cislo2;
    $text = "Provadim deleni";
}
else {
    $_SESSION['chyba_if'] = "Neznama operace";
    header(header: "Location: index.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Vysledek IF</title>
</head>
<body>
<section>
    <form>
    <h2>Vysledek operace (IF/ELSE): </h2>
    <p><?= $cislo1 ?> <?= $operace ?> <?= $cislo2 ?> = <?= $vysledek ?></p>
    <p><a href="index.php">Zpet na kalkulacku</a></p>
    </form>
</section>    
</body>
</html>