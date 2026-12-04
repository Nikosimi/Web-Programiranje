<?php
require "zastita.php";
zahtijevajPrijavu();
require "spoj.php";

$smjer = (($_GET["sort"] ?? "") === "desc") ? "DESC" : "ASC";

$rezultat = $conn->query("SELECT id, naziv, opis, kolicina, cijena FROM proizvodi ORDER BY cijena $smjer");

$trgovac = $_SESSION["uloga"] === "trgovac";

$poruke = [
    "uredeno" => "Proizvod je uspješno izmijenjen.",
    "obrisano" => "Proizvod je obrisan.",
];

$poruka = $poruke[$_GET["pruka"] ?? ""] ?? "";

?>
<!DOCTYPE html>
<html lang="hr">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Proizvodi</title>
        <link rel="stylesheet" href="stil.css">
    </head>
    <body>
        <h1>Naši proizvodi</h1>
        <p>Prijavljeni ste kao 
            <?= e($_SESSION["ime"]) ?>
            <?= e($_SESSION["prezime"]) ?>
            <?= e($_SESSION["uloga"]) ?>.
        </p>
        <p class="izbornik">
            <?php if ($trgovac): ?>
                <a href="dodaj_proizvod.php">Unos proizvoda</a>
            <?php endif; ?>
            <a href="odjava.php">Odjava</a>
        </p>
        <?php if ($poruka !== ""): ?>
            <p class="uspjeh"><?= e($poruka) ?></p>
        <?php endif; ?>
        <p>Poredaj po cijeni:
            <a href="ispis.php?sort=asc">od najmanje</a>
            <a href="ispis.php?sort=desc">od najveće</a>
        </p>
        <table>
            <tr>
                <th>Naziv</th>
                <th>Opis</th>
                <th>Količina</th>
                <th>Cijena (€)</th>
                <?php if ($trgovac): ?>
                    <th>Akcije</th>
                <?php endif; ?>
            </tr>
            <?php while ($red = $rezultat->fetch_assoc()): ?>
                <tr>
                    <td><?= e($red["naziv"])?></td>
                    <td><?= e($red["opis"])?></td>
                    <td class="broj"><?= e($red["kolicina"])?></td>
                    <td class="broj"><?= e(number_format($red["cijena"], 2, ", ", ".")) ?></td>
                    <?php if ($trgovac): ?>
                        <td>
                            <a href="uredi.php?id=<?= e($red["id"]) ?>">Uredi</a>
                            <form class="inline" method="post" action="obrisi.php" onsubmit="return confirm('Obrisati proizvod?')">
                                <input type="hidden" name="id" value="<?= e($red["id"]) ?>">
                                <button type="submit">Obriši</button>
                            </form>
                        </td>
                    <?php endif; ?>
                </tr>
            <?php endwhile; ?>
        </table>
    </body>
</html>