<?php

$viestit = [
    "asiakas_lisatty" => "Asiakas lisättiin onnistuneesti!",
    "auto_lisatty" => "Auto lisättiin onnistuneesti!",
    "auto_muokattu" => "Auton tiedot päivitetty onnistuneesti.",
    "vuokraus_lisatty" => "Vuokraus lisättiin onnistuneesti!",
    "auto_palautettu" => "Auto palautettiin onnistuneesti!",
    "vuokraus_poistettu" => "Vuokraus poistettiin onnistuneesti!",
    "auto_poistettu" => "Auto poistettiin onnistuneesti!",
    "asiakas_poistettu" => "Asiakas poistettiin onnistuneesti!"
];

$viesti = "";

if (isset($_GET["viesti"])) {
    $avain = $_GET["viesti"];

    if (array_key_exists($avain, $viestit)) {
        $viesti = $viestit[$avain];
    }
}
$viestiluokka = "onnistuminen";