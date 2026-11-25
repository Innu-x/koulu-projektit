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
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lisää auto | AutoHub</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>

<header class="site-header">
    <a href="../index.php" class="logo">AUTO<span>HUB</span></a>

    <nav>
        <a href="../index.php">Etusivu</a>
        <a href="katsele_autoja.php">Autot</a>
        <a href="lisaa_auto.php">Lisää auto</a>
        <a href="katsele_asiakkaita.php">Asiakkaat</a>
        <a href="lisaa_asiakas.php">Lisää asiakas</a>
        <a href="katsele_vuokrauksia.php">Vuokraukset</a>
        <a href="lisaa_vuokraus.php">Uusi vuokraus</a>
        <a href="poista_vuokraus.php">Poista vuokraus</a>
    </nav>
</header>

<main>
    <div class="content-container">
        <p class="eyebrow">AUTOHUB / AUTOKALUSTO</p>
        <h1>Lisää uusi auto</h1>
        <p>Syötä uuden auton tiedot autovalikoimaan.</p>

        <?php if ($viesti !== "") { ?>
            <p class="viesti"><?php echo htmlspecialchars($viesti); ?></p>
        <?php } ?>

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

        <p><a href="katsele_autoja.php">← Takaisin autojen listaukseen</a></p>
    </div>
</main>

<footer class="site-footer">
    <p>© 2026 AutoHub – Helppoa autonvuokrausta</p>
</footer>

</body>
</html>
