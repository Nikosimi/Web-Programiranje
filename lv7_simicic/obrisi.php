<?php
require "zastita.php";
zahtijevajTrgovca();
require "spoj.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: ispis.php");
    exit;
}

$id = filter_var($_POST["id"] ?? "", FILTER_VALIDATE_INT);
if ($id === false) {
    header("Location: ispis.php");
    exit;
}

$stmt = $conn->prepare("DELETE FROM proizvodi WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();

header("Location: ispis:php?poruka=obrisano");
exit;