<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

require_once __DIR__ . "/db.php";
require_once __DIR__ . "/viestit.php";

$id = isset($_GET["id"]) ? (int) $_GET["id"] : 0;
$virhe = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $id = (int) $_POST["id"];
    $rekno = trim($_POST["rekno"]);
    $valmistaja = trim($_POST["valmistaja"]);
    $malli = trim($_POST["malli"]);
    $onkoautomaatti = (int) $_POST["onkoautomaatti"];
    $moottori = trim($_POST["moottori"]);
    $istumapaikat = (int) $_POST["istumapaikat"];
    $hinta = (float) $_POST["hinta"];

    // Tarkistetaan, ettei rekisterinumero ole jo käytössä
    $tarkistus = $yhteys->prepare(
        "SELECT id FROM auto WHERE rekno = ? AND id <> ?"
    );

    $tarkistus->bind_param("si", $rekno, $id);
    $tarkistus->execute();

    $tulos = $tarkistus->get_result();

    if ($tulos->num_rows > 0) {
        $virhe = "Rekisterinumero on jo käytössä.";
    }

    $tarkistus->close();
    
    if ($virhe === "") {

        $sql = "UPDATE auto SET
                rekno = ?,
                valmistaja = ?,
                malli = ?,
                onkoautomaatti = ?,
                moottori = ?,
                istumapaikat = ?,
                hinta = ?
                WHERE id = ?";

        $stmt = $yhteys->prepare($sql);

        $stmt->bind_param(
            "sssisidi",
            $rekno,
            $valmistaja,
            $malli,
            $onkoautomaatti,
            $moottori,
            $istumapaikat,
            $hinta,
            $id
        );

        if ($stmt->execute()) {
            $stmt->close();
            header("Location: katsele_autoja.php?viesti=auto_muokattu");
            exit();
        } else {
            $virhe = "Auton tietojen päivittäminen epäonnistui: " . $stmt->error;
        }

        $stmt->close();
    }
}

// Haetaan muokattava auto
$stmt = $yhteys->prepare("SELECT * FROM auto WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();

$tulos = $stmt->get_result();
$auto = $tulos->fetch_assoc();

$stmt->close();

if (!$auto) {
    $virhe = "Autoa ei löytynyt.";
}
?>
<!DOCTYPE html>
<html lang="fi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Muokkaa autoa | AutoHub</title>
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
    </nav>
</header>

<main>

    <div class="content-container">

        <h1>Muokkaa auton tietoja</h1>

        <?php if ($virhe !== "") { ?>

            <p class="viesti virhe">
                <?= htmlspecialchars($virhe) ?>
            </p>

        <?php } else { ?>

            <form method="POST">

                <!-- Säilytetään auton tunniste -->
                <input type="hidden" name="id"
                       value="<?= (int)$auto['id'] ?>">

                <label>Rekisterinumero:</label>
                <input type="text" name="rekno"
                    value="<?= htmlspecialchars($auto['rekno']) ?>" required>

                <br><br>

                <label>Valmistaja:</label>
                <input type="text" name="valmistaja"
                    value="<?= htmlspecialchars($auto['valmistaja']) ?>" required>

                <br><br>

                <label>Malli:</label>
                <input type="text" name="malli"
                    value="<?= htmlspecialchars($auto['malli']) ?>" required>

                <br><br>

                <label>Vaihteisto:</label>
                <select name="onkoautomaatti">
                    <option value="1" <?= $auto['onkoautomaatti'] == 1 ? 'selected' : '' ?>>Automaatti</option>
                    <option value="0" <?= $auto['onkoautomaatti'] == 0 ? 'selected' : '' ?>>Manuaali</option>
                </select>

                <br><br>

                <label>Moottori:</label>
                <input type="text" name="moottori"
                    value="<?= htmlspecialchars($auto['moottori']) ?>" required>

                <br><br>

                <label>Istumapaikat:</label>
                <input type="number" name="istumapaikat"
                    value="<?= (int)$auto['istumapaikat'] ?>" required>

                <br><br>

                <label>Hinta:</label>
                <input type="number" step="0.01" name="hinta"
                    value="<?= htmlspecialchars($auto['hinta']) ?>" required>

                <br><br>

                <button type="submit">Tallenna muutokset</button>

            </form>

        <?php } ?>

        <p><a href="katsele_autoja.php">← Takaisin autoihin</a></p>

    </div>

</main>

<footer class="site-footer">
    <p>© 2026 AutoHub</p>
</footer>

</body>
</html>