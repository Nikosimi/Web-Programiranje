<?php
require "zastita.php";
zahtijevajTrgovca();
require "spoj.php";
require "provjera_proizvoda.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: dodaj_proizvod.php");
    exit;
}

[$proizvod, $greske] = provjeriProizvod($_POST);

if (empty($greske)) {
    $kolicina = (int)$proizvod["kolicina"];
    $cijena = (float)$proizvod["cijena"];

    $stmt = $conn->prepare("INSERT INTO proizvodi (naziv, opis, kolicina, cijena) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssid", $proizvod["naziv"], $proizvod["opis"], $kolicina, $cijena);
    $stmt->execute();
}
?>

<!DOCTYPE html>
<html lang="hr">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Unos proizvoda</title>
        <link rel="stylesheet" href="stil.css">
    </head>
    <body>
        <h1>Unos proizvoda</h1>

        <?php if (empty($greske)): ?>
            <p class="uspjeh">Proizvod "<?= e($proizvod["naziv"]) ?>" je uspješno dodan.</p>
        <?php else: ?>
            <p class="greska">Proizvod nije dodan:</p>
            <ul>
                <?php foreach ($greske as $greska): ?>
                    <li class="greska"><?= e($greska) ?></li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>

        <p class="izbornik">
            <a href="dodaj_proizvod.php">Novi unos</a>
            <a href="ispis.php">Popis proizvoda</a>
        </p>
    </body>
</html>