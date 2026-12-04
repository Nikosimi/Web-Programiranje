
<?php
require "zastita.php";
zahtijevajTrgovca();
require "spoj.php";
require "provjera_proizvoda.php";

$id = filter_var($_POST["id"] ?? $_GET["id"] ?? "", FILTER_VALIDATE_INT);

if ($id === false || $id === null || $id <= 0) {
    header("Location: ispis.php");
    exit;
}

$greske = [];

$stmt = $conn->prepare("SELECT naziv, opis, kolicina, cijena FROM proizvodi WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();

$proizvod = $stmt->get_result()->fetch_assoc();

if ($proizvod === null) {
    header("Location: ispis.php");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    [$noviProizvod, $greske] = provjeriProizvod($_POST);

    if (empty($greske)) {
        $kolicina = (int)$noviProizvod["kolicina"];
        $cijena = (float)$noviProizvod["cijena"];

        $stmt = $conn->prepare("UPDATE proizvodi SET naziv = ?, opis = ?, kolicina = ?, cijena = ? WHERE id = ?");
        $stmt->bind_param("ssidi", $noviProizvod["naziv"], $noviProizvod["opis"], $kolicina, $cijena, $id);
        $stmt->execute();

        header("Location: ispis.php?poruka=uredjeno");
        exit;
    } else {
        $proizvod = $noviProizvod;
    }
}
?>

<!DOCTYPE html>
<html lang="hr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Uredi proizvod</title>
    <link rel="stylesheet" href="stil.css">
</head>
<body>
    <h1>Uredi proizvod</h1>
    <p class="izbornik">
        <a href="ispis.php">Popis proizvoda</a>
        <a href="odjava.php">Odjava</a>
    </p>

    <?php foreach ($greske as $greska): ?>
        <p class="greska"><?= e($greska) ?></p>
    <?php endforeach; ?>

    <form class="obrazac" method="post" action="uredi.php">
        <input type="hidden" name="id" value="<?= e($id) ?>">
        <?php require "polje_proizvoda.php"; ?>
        <br>
        <button class="gumb" type="submit">Spremi promjene</button>
    </form>
</body>
</html>
