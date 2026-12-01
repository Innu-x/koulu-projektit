<?php
require_once __DIR__ . "/db.php";

header("Content-Type: application/json; charset=UTF-8");

$aloituspvm = $_GET["aloituspvm"] ?? "";
$lopetuspvm = $_GET["lopetuspvm"] ?? "";

if ($aloituspvm === "" || $lopetuspvm === "" || $lopetuspvm < $aloituspvm) {
    echo json_encode([]);
    exit;
}

$sql = "SELECT id, valmistaja, malli, rekno, hinta
        FROM auto
        WHERE onkovapaa = 1
        AND id NOT IN (
            SELECT autoid
            FROM sopimus
            WHERE aloituspvm <= ?
            AND lopetuspvm >= ?
            AND palautettu IS NULL
        )
        ORDER BY valmistaja, malli";

$stmt = $yhteys->prepare($sql);
$stmt->bind_param("ss", $lopetuspvm, $aloituspvm);
$stmt->execute();

$tulos = $stmt->get_result();

$autot = [];

while ($rivi = $tulos->fetch_assoc()) {
    $autot[] = $rivi;
}

echo json_encode($autot, JSON_UNESCAPED_UNICODE);

$stmt->close();
?>
