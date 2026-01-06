<?php 
session_start();
$cislo1_if = $_SESSION['cislo1_if'] ?? '';
$cislo2_if = $_SESSION['cislo2_if'] ?? '';
$operace_if = $_SESSION['operace_if'] ?? '';

$cislo1_switch = $_SESSION['cislo1_switch'] ?? '';
$cislo2_switch = $_SESSION['cislo2_switch'] ?? '';
$operace_switch = $_SESSION['operace_switch'] ?? '';

$cislo1_post = $_SESSION['cislo1_post'] ?? '';
$cislo2_post = $_SESSION['cislo2_post'] ?? '';
$operace_post = $_SESSION['operace_post'] ?? '';

$cislo1_get = $_SESSION['cislo1_get'] ?? '';
$cislo2_get = $_SESSION['cislo2_get'] ?? '';
$operace_get = $_SESSION['operace_get'] ?? '';

$chyba_if = $_SESSION ['chyba_if'] ?? '';
$chyba_switch = $_SESSION ['chyba_switch'] ?? '';
unset($_SESSION['chyba_if'], $_SESSION['chyba_switch']);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kalkulačka a větvení</title>
</head>
<body>

    <h1>Kalkulačka - ukázky větvení a předávání </h1>
    <section>
        <h2>
            Větvení pomocí IF/ELSE (předávání přes SESSION)
        </h2>
    

<?php if($chyba_if): ?>
    <p class = "chyba"><?=  $chyba_if ?></p>
    <?php endif; ?>
    <form action="vypocet_if.php" method="post">
        <input type="text" name="cislo1" placeholder="Číslo 1" value="<?=  htmlspecialchars(string: $cislo1_if) ?>">
        <input type="text" name="cislo2" placeholder="Číslo 2" value="<?=  htmlspecialchars(string: $cislo2_if) ?>">
        <div class = "operace">
            <label><input type="radio" name="operace" value="+" <?= $operace_if=="+"?"checked":"" ?>>Sčítání</label>
            <label><input type="radio" name="operace" value="-" <?= $operace_if=="-"?"checked":"" ?>>Odčítání</label>
            <label><input type="radio" name="operace" value="*" <?= $operace_if=="*"?"checked":"" ?>>Násobení</label>
            <label><input type="radio" name="operace" value="/" <?= $operace_if=="/"?"checked":"" ?>>Dělení</label>
        </div>
        <button type="submit">Vypočítat (IF/ELSE)</button>
    </form>
</section>

<section>
    <h2>Vetveni pomoc SWITCH (predavani pres SESSION)</h2>
    <?php if($chyba_switch): ?>
    <?=  $chyba_switch ?>
    <?php endif; ?>
    <form action="vypocet_switch.php" method="post">
    <input type="text" name="cislo1" placeholder="Číslo 1" value="<?=  htmlspecialchars(string: $cislo1_switch) ?>">
        <input type="text" name="cislo2" placeholder="Číslo 2" value="<?=  htmlspecialchars(string: $cislo2_switch) ?>">
        <div class = "operace">
            <label><input type="radio" name="operace" value="+" <?= $operace_switch=="+"?"checked":"" ?>>Sčítání</label>
            <label><input type="radio" name="operace" value="-" <?= $operace_switch=="-"?"checked":"" ?>>Odčítání</label>
            <label><input type="radio" name="operace" value="*" <?= $operace_switch=="*"?"checked":"" ?>>Násobení</label>
            <label><input type="radio" name="operace" value="/" <?= $operace_switch=="/"?"checked":"" ?>>Dělení</label>
        </div>
        <button type="submit">Vypocitat (SWITCH)</button>
    </form>
</section>

<section>
    <h2>Vetveni pomoc POST (predavani pres SESSION)</h2>
    <?php if($chyba_post): ?>
    <?=  $chyba_post ?>
    <?php endif; ?>
    <form action="vypocet_post.php" method="post">
    <input type="text" name="cislo1" placeholder="Číslo 1" value="<?=  htmlspecialchars(string: $cislo1_post) ?>">
        <input type="text" name="cislo2" placeholder="Číslo 2" value="<?=  htmlspecialchars(string: $cislo2_post) ?>">
        <div class = "operace">
            <label><input type="radio" name="operace" value="+" <?= $operace_post=="+"?"checked":"" ?>>Sčítání</label>
            <label><input type="radio" name="operace" value="-" <?= $operace_post=="-"?"checked":"" ?>>Odčítání</label>
            <label><input type="radio" name="operace" value="*" <?= $operace_post=="*"?"checked":"" ?>>Násobení</label>
            <label><input type="radio" name="operace" value="/" <?= $operace_post=="/"?"checked":"" ?>>Dělení</label>
        </div>
        <button type="submit">Vypocitat (POST)</button>
    </form>
</section>
</body>
</html>