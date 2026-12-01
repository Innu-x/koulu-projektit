
<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

require_once __DIR__ . "/db.php";
require_once __DIR__ . "/viestit.php";

$virhe = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    // Auton tiedot lomakkeelta
    $rekno = trim($_POST["rekno"]);
    $valmistaja = trim($_POST["valmistaja"]);
    $malli = trim($_POST["malli"]);
    $onkoautomaatti = (int) $_POST["onkoautomaatti"];
    $moottori = trim($_POST["moottori"]);
    $istumapaikat = (int) $_POST["istumapaikat"];
    $hinta = (float) $_POST["hinta"];

    // Tarkistetaan ladattu kuva
    $kuva_ladattu = isset($_FILES["kuva"]) &&
                    $_FILES["kuva"]["error"] !== UPLOAD_ERR_NO_FILE;

    if ($kuva_ladattu) {

        if ($_FILES["kuva"]["error"] !== UPLOAD_ERR_OK) {
            $virhe = "Kuvan lataaminen epäonnistui.";

        } elseif ($_FILES["kuva"]["size"] > 500000) {
            $virhe = "Kuvan koko saa olla enintään 500 kt.";

        } elseif (!preg_match('/^[A-Za-z0-9-]+$/', $malli)) {
            $virhe = "Auton mallin nimessä saa olla vain kirjaimia, numeroita ja viiva.";

        } else {
            $tiedot = getimagesize($_FILES["kuva"]["tmp_name"]);

            if ($tiedot === false || $tiedot[2] !== IMAGETYPE_PNG) {
                $virhe = "Tiedoston pitää olla oikea PNG-kuva.";
            }
        }
    }

    // Tallennetaan auto tietokantaan
    if ($virhe === "") {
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
        if ($kuva_ladattu) {
            move_uploaded_file(
                $_FILES["kuva"]["tmp_name"],
                "../images/" . $malli . ".png"
            );
        }
        $stmt->close();
        header("Location: katsele_autoja.php?viesti=auto_lisatty");
        exit();
    } else {
        $virhe = "Auton lisääminen epäonnistui: " . $stmt->error;
    }

    $stmt->close();
    }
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

        <?php if ($virhe !== "") { ?>
            <p class="viesti"><?php echo htmlspecialchars($virhe); ?></p>
        <?php } ?>

        <form method="POST" enctype="multipart/form-data">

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
            
            <label>Auton kuva (PNG):</label>
            <input type="file" name="kuva" accept="image/png">
            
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
