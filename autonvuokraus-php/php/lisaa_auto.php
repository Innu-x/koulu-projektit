<?php
require_once __DIR__ . "/db.php";

$viesti = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    // Auton tiedot lomakkeelta
    $rekno = $_POST["rekno"];
    $valmistaja = $_POST["valmistaja"];
    $malli = $_POST["malli"];
    $onkoautomaatti = $_POST["onkoautomaatti"];
    $moottori = $_POST["moottori"];
    $istumapaikat = $_POST["istumapaikat"];
    $hinta = $_POST["hinta"];

    // Tallennetaan auto tietokantaan
    $sql = "INSERT INTO auto
            (rekno, valmistaja, malli, onkoautomaatti, moottori, istumapaikat, hinta, onkovapaa)
            VALUES (?, ?, ?, ?, ?, ?, ?, 1)";

    $stmt = $yhteys->prepare($sql);

    $stmt->bind_param(
        "sssisid",
        $rekno,
        $valmistaja,
        $malli,
        $onkoautomaatti,
        $moottori,
        $istumapaikat,
        $hinta
    );

    if ($stmt->execute()) {
        $viesti = "Auto lisättiin onnistuneesti!";
    } else {
        $viesti = "Auton lisääminen epäonnistui: " . $stmt->error;
    }

    $stmt->close();
}
?>
<!DOCTYPE html>
<html lang="fi">
<head>
    <meta charset="UTF-8">
    <title>Lisää auto</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>

    <h1>Lisää uusi auto</h1>

    <p><?php echo $viesti; ?></p>

    <form method="POST">

        <label>Rekisterinumero:</label>
        <input type="text" name="rekno" required>

        <label>Valmistaja:</label>
        <input type="text" name="valmistaja" required>

        <label>Malli:</label>
        <input type="text" name="malli" required>

        <label>Vaihteisto:</label>
        <select name="onkoautomaatti" required>
            <option value="1">Automaatti</option>
            <option value="0">Manuaali</option>
        </select>

        <label>Moottori:</label>
        <input type="text" name="moottori" required>

        <label>Istumapaikat:</label>
        <input type="number" name="istumapaikat" min="1" required>

        <label>Hinta / päivä (€):</label>
        <input type="number" name="hinta" min="0.01" step="0.01" required>

        <button type="submit">Lisää auto</button>

    </form>

    <p><a href="../index.php">Takaisin etusivulle</a></p>

</body>
</html>