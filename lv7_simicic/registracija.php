<?php
require "zastita.php";
require "spoj.php";

$greske = [];
$ime = "";
$prezime = "";
$email = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $ime = trim($_POST["ime"] ?? "");
    $prezime = trim($_POST["prezime"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $lozinka = trim($_POST["lozinka"] ?? "");
    $lozinka2 = trim($_POST["lozinka2"] ?? "");

    if ($ime === "" || $prezime === "") {
        $greske[] = "Unesite ime i prezime.";
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $greske[] = "E-mail adresa nije ispravna";
    }
    if (mb_strlen($lozinka) < 8) {
        $greske[] = "Lozinka mora imati barem 8 znakova.";
    }
    if ($lozinka !== $lozinka2) {
        $greske[] = "Lozinke se ne podudaraju.";
    }

    if (empty($greske)) {
        $stmt = $conn->prepare("SELECT id FROM korisnici WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        if ($stmt->get_result()->fetch_assoc()) {
            $greske[] = "Korisnik s tom e-mail adresom već postoji.";
        }
    }

    if (empty($greske)) {
        $sazetak = password_hash($lozinka, PASSWORD_DEFAULT);
        $uloga = "kupac";

        $stmt = $conn->prepare("INSERT INTO korisnici (ime, prezime, email, lozinka, uloga) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("sssss", $ime, $prezime, $email, $sazetak, $uloga);
        $stmt->execute();

        session_regenerate_id(true);
        $_SESSION["prijavljen"] = true;
        $_SESSION["email"] = $email;
        $_SESSION["ime"] = $ime;
        $_SESSION["prezime"] = $prezime;
        $_SESSION["uloga"] = $uloga;

        header("Location: ispis.php");
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="hr">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Registracija</title>
        <link rel="stylesheet" href="stil.css">
    </head>
    <body>
        <h1>Registracija</h1>
        <?php foreach ($greske as $greska): ?>
            <p class="greska"><?= e($greska) ?></p>
        <?php endforeach; ?>
        <form class="obrazac" method="post" action="registracija.php">
            <label for="ime">Ime:</label>
            <input type="text" id="ime" name="ime" value="<?= e($ime) ?>">

            <label for="prezime">Prezime:</label>
            <input type="text" id="prezime" name="prezime" value="<?= e($prezime) ?>">

            <label for="ime">E-mail:</label>
            <input type="text" id="email" name="email" value="<?= e($email) ?>">

            <label for="lozinka">Lozinka:</label>
            <input type="password" id="lozinka" name="lozinka">

            <label for="lozinka2">Ponovljena lozinka:</label>
            <input type="password" id="lozinka2" name="lozinka2">

            <br><button class="gumb" type="submit">Registriraj se</button>
        </form>
        <p class="izbornik">
            <a href="prijava.php">Već imate račun? Prijavite se.</a>
            <a href="index.php">Naslovna</a>
        </p>
    </body>
</html>