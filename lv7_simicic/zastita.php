<?php
session_start();
function zahtijevajPrijavu() {
    if(empty($_SESSION["prijavljen"])){
        header("Location: prijava.php");
        exit;
    }
}

function zahtijevajTrgovca() {
    zahtijevajPrijavu();
    if($_SESSION["uloga"] !== "trgovac"){
        header("Location: ispis.php");
        exit();
    }
}

function e($tekst) {
    return htmlspecialchars((string)$tekst, ENT_QUOTES, "UTF-8");
}