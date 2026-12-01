<?php

require_once __DIR__ . "/db.php";

header("Content-Type: application/json; charset=utf-8");

// Haetaan valitut päivämäärät
$aloitus = $_GET["aloitus"] ?? "";
$lopetus = $_GET["lopetus"] ?? "";

// Jos päivämääriä ei ole valittu, näytetään kaikki autot
if ($aloitus === "" || $lopetus === "") {

    $sql = "SELECT id, rekno, valmistaja, malli, hinta, onkovapaa
            FROM auto";

    $tulos = $yhteys->query($sql);

} else {

    // Haetaan autot, joilla ei ole päällekkäistä vuokrausta
    $sql = "SELECT a.id, a.rekno, a.valmistaja, a.malli,
                   a.hinta, a.onkovapaa
            FROM auto a
            WHERE NOT EXISTS (
                SELECT 1
                FROM sopimus s
                WHERE s.autoid = a.id
                AND s.aloituspvm <= ?
                AND s.lopetuspvm >= ?
                AND s.palautettu IS NULL
            )";

    $kysely = $yhteys->prepare($sql);
    $kysely->bind_param("ss", $lopetus, $aloitus);
    $kysely->execute();

    $tulos = $kysely->get_result();
}

// Palautetaan autot JSON-muodossa
echo json_encode($tulos->fetch_all(MYSQLI_ASSOC));

?>