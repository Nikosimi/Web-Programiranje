<?php
require "zastita.php";
zahtijevajTrgovca();

$proizvod = ["naziv" => "", "opis" => "", "kolicina" => "", "cijena" => ""];

?>

<!DOCTYPE html>
<html lang="hr">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Dodaj proizvod</title>
        <link rel="stylesheet" href="stil.css">
    </head>
    <body>
        <h1>Dobro došli, <?= e($_SESSION["ime"]) ?> <?= e($_SESSION["prezime"]) ?></h1>
        <p class="izbornik">
            <a href="ispis.php">Popis proizvoda</a>
            <a href="odjava.php">Odjava</a>
        </p>
        <h2>Novi proizvod</h2>
        <form class="obrazac" method="post" action="unos.php">
            <?php require "polje_proizvoda.php"; ?>
            <br><button class="gumb" type="submit">Spremi proizvod</button>
        </form>
    </body>
</html>