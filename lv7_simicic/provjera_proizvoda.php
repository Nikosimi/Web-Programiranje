
<?php

function provjeriProizvod($ulaz) {
    $proizvod = [
        "naziv" => trim($ulaz["naziv"] ?? ""),
        "opis" => trim($ulaz["opis"] ?? ""),
        "kolicina" => trim($ulaz["kolicina"] ?? ""),
        "cijena" => str_replace(",", ".", trim($ulaz["cijena"] ?? "")),
    ];

    $greske = [];

    if ($proizvod["naziv"] === "" || mb_strlen($proizvod["naziv"]) > 100) {
        $greske[] = "Naziv je obavezan i može imati najviše 100 znakova.";
    }

    if (mb_strlen($proizvod["opis"]) > 1000) {
        $greske[] = "Opis može imati najviše 1000 znakova.";
    }

    if (filter_var($proizvod["kolicina"], FILTER_VALIDATE_INT, ["options" => ["min_range" => 0]]) === false) {
        $greske[] = "Količina mora biti cijeli broj jednak ili veći od 0.";
    }

    if (
        !is_numeric($proizvod["cijena"]) ||
        $proizvod["cijena"] < 0
    ) {
        $greske[] = "Cijena mora biti broj jednak ili veći od 0.";
    }

    return [$proizvod, $greske];
}
