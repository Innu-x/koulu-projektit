
<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

require_once __DIR__ . "/db.php";
require_once __DIR__ . "/viestit.php";

// Haetaan asiakkaat pudotusvalikkoon
$asiakkaat = $yhteys->query(
    "SELECT id, etunimi, sukunimi FROM asiakas ORDER BY sukunimi"
);

// Haetaan vapaat autot pudotusvalikkoon
$autot = $yhteys->query(
    "SELECT id, valmistaja, malli, rekno FROM auto WHERE onkovapaa = 1"
);

$virhe = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $asiakasid = (int) $_POST["asiakasid"];
    $autoid = (int) $_POST["autoid"];
    $aloituspvm = $_POST["aloituspvm"];
    $lopetuspvm = $_POST["lopetuspvm"];

    if ($asiakasid === 0 || $autoid === 0 || $aloituspvm === "" || $lopetuspvm === "") {
        $virhe = "Täytä kaikki kentät.";

    } elseif ($aloituspvm < date("Y-m-d")) {
        $virhe = "Aloituspäivä ei voi olla menneisyydessä.";

    } elseif ($lopetuspvm < $aloituspvm) {
        $virhe = "Loppupäivä ei voi olla ennen alkupäivää.";

    } else {

        $vapaustarkistus = $yhteys->prepare(
            "SELECT id FROM auto WHERE id = ? AND onkovapaa = 1"
        );

        $vapaustarkistus->bind_param("i", $autoid);
        $vapaustarkistus->execute();

        $auto_vapaa = $vapaustarkistus->get_result()->num_rows > 0;
        $vapaustarkistus->close();

        if (!$auto_vapaa) {
            $virhe = "Auto ei ole vapaana.";

        } else {

            // Tarkistetaan, onko auto jo varattu kyseiselle ajalle
            $sql_tarkistus = "SELECT id FROM sopimus
                            WHERE autoid = ?
                            AND palautettu IS NULL
                            AND aloituspvm <= ?
                            AND lopetuspvm >= ?";

            $tarkistus = $yhteys->prepare($sql_tarkistus);
            $tarkistus->bind_param("iss", $autoid, $lopetuspvm, $aloituspvm);
            $tarkistus->execute();

            $varaus_loytyi = $tarkistus->get_result()->num_rows > 0;
            $tarkistus->close();

            if ($varaus_loytyi) {
                $virhe = "Auto on jo varattu kyseiselle ajalle.";

            } else {

                $sql = "INSERT INTO sopimus
                        (asiakasid, autoid, aloituspvm, lopetuspvm)
                        VALUES (?, ?, ?, ?)";

                $stmt = $yhteys->prepare($sql);

                $stmt->bind_param(
                    "iiss",
                    $asiakasid,
                    $autoid,
                    $aloituspvm,
                    $lopetuspvm
                );

                if ($stmt->execute()) {

                    // Merkitään auto varatuksi
                    $paivitys = $yhteys->prepare(
                        "UPDATE auto SET onkovapaa = 0 WHERE id = ?"
                    );

                    $paivitys->bind_param("i", $autoid);

                    if ($paivitys->execute()) {
                        $paivitys->close();
                        $stmt->close();

                        header("Location: katsele_vuokrauksia.php?viesti=vuokraus_lisatty");
                        exit();

                    } else {
                        $virhe = "Auton varaustilan päivittäminen epäonnistui: " . $paivitys->error;
                        $paivitys->close();
                        $stmt->close();
                    }

                } else {
                    $virhe = "Vuokrauksen tallentaminen epäonnistui: " . $stmt->error;
                    $stmt->close();
                }
            }
        }
    }
}
?>


<!DOCTYPE html>
<html lang="fi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Uusi vuokraus | AutoHub</title>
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
        <p class="eyebrow">AUTOHUB / VARAUKSET</p>
        <h1>Uusi vuokraus</h1>
        <p>Valitse asiakas, auto ja vuokrauksen ajankohta.</p>

        <?php if ($viesti !== "") { ?>
            <p class="viesti"><?= htmlspecialchars($viesti) ?></p>
        <?php } ?>

        <?php if ($virhe !== "") { ?>
            <p class="viesti"><?= htmlspecialchars($virhe) ?></p>
        <?php } ?>

        <form method="POST">

            <label>Asiakas</label>
            <select name="asiakasid" required>
                <option value="">Valitse asiakas</option>
                <?php while ($asiakas = $asiakkaat->fetch_assoc()) { ?>
                    <option value="<?= $asiakas['id'] ?>">
                        <?= htmlspecialchars($asiakas['etunimi'] . " " . $asiakas['sukunimi']) ?>
                    </option>
                <?php } ?>
            </select>

            <label>Auto</label>
            <select name="autoid" required>
                <option value="">Valitse auto</option>
                <?php while ($auto = $autot->fetch_assoc()) { ?>
                    <option value="<?= $auto['id'] ?>">
                        <?= htmlspecialchars($auto['valmistaja'] . " " . $auto['malli'] . " (" . $auto['rekno'] . ")") ?>
                    </option>
                <?php } ?>
            </select>

            <label>Vuokrauksen alkupäivä</label>
            <input type="date" name="aloituspvm" required>

            <label>Vuokrauksen loppupäivä</label>
            <input type="date" name="lopetuspvm" required>

            <button type="submit">Tallenna vuokraus</button>

        </form>

        <p><a href="katsele_vuokrauksia.php">← Takaisin vuokrauksiin</a></p>
    </div>
</main>

<footer class="site-footer">
    <p>© 2026 AutoHub – Helppoa autonvuokrausta</p>
</footer>

</body>
</html>
