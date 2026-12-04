<?php
require "zastita.php";
require "spoj.php";

$greska = "";
$email = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = trim($_POST["email"] ?? "");
    $lozinka = trim($_POST["lozinka"] ?? "");

    $stmt = $conn->prepare("SELECT ime, prezime, email, lozinka, uloga FROM korisnici WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $korisnik = $stmt->get_result()->fetch_assoc();

    if($korisnik && password_verify($lozinka, $korisnik["lozinka"])) {
        session_regenerate_id(true);
        $_SESSION["prijavljen"] = true;
        $_SESSION["email"] = $korisnik["email"];
        $_SESSION["ime"] = $korisnik["ime"];
        $_SESSION["prezime"] = $korisnik["prezime"];
        $_SESSION["uloga"] = $korisnik["uloga"];

        if ($korisnik["uloga"] === "trgovac") {
            header("Location: dodaj_proizvod.php");
        }else {
            header("Location: ispis.php");
        }
        exit;
    }
    $greska = "Neispravan e-mail ili lozinka";
}
?>

<!DOCTYPE html>
<html lang="hr">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="stylesheet" href="stil.css">
    </head>
    <body>
        <h1>Prijava</h1>

        <?php if ($greska !== ""): ?>
            <p class="greska"><?=e($greska) ?></p>
        <?php endif; ?>
        <form class="obrazac" method="post" action="prijava.php">
            <label for="email">E-mail:</label>
            <input type="text" id="email" name="email" value="<?= e($email) ?>">

            <label for="lozinka">Lozinka:</label>
            <input type="password" id="lozinka" name="lozinka">

            <br><button class="gumb" type="submit">Prijavi se</button>
        </form>
        <p class="izbornik">
            <a href="registracija.php">Nemate račun? Registrirajte se</a>
            <a href="index.php">Naslovna</a>
        </p>
    </body>
</html>