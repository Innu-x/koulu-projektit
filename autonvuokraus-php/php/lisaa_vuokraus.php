<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

require_once __DIR__ . "/db.php";

// Haetaan asiakkaat pudotusvalikkoon
$asiakkaat = $yhteys->query(
    "SELECT id, etunimi, sukunimi FROM asiakas ORDER BY sukunimi"
);

// Haetaan vapaat autot pudotusvalikkoon
$autot = $yhteys->query(
    "SELECT id, valmistaja, malli, rekno FROM auto WHERE onkovapaa = 1"
);


$viesti = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $asiakasid = (int) $_POST["asiakasid"];
    $autoid = (int) $_POST["autoid"];
    $aloituspvm = $_POST["aloituspvm"];
    $lopetuspvm = $_POST["lopetuspvm"];

    if ($asiakasid === 0 || $autoid === 0 || $aloituspvm === "" || $lopetuspvm === "") {
        $viesti = "Täytä kaikki kentät.";

    } elseif ($aloituspvm < date("Y-m-d")) {
        $viesti = "Aloituspäivä ei voi olla menneisyydessä.";

    } elseif ($lopetuspvm < $aloituspvm) {
        $viesti = "Loppupäivä ei voi olla ennen alkupäivää.";

    } else {

        $vapaustarkistus = $yhteys->prepare(
            "SELECT id FROM auto WHERE id = ? AND onkovapaa = 1"
        );

        $vapaustarkistus->bind_param("i", $autoid);
        $vapaustarkistus->execute();

        $auto_vapaa = $vapaustarkistus->get_result()->num_rows > 0;
        $vapaustarkistus->close();

        if (!$auto_vapaa) {
            $viesti = "Auto ei ole vapaana.";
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
            $viesti = "Auto on jo varattu kyseiselle ajalle.";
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
            $paivitys->execute();
            $paivitys->close();

            $viesti = "Vuokraus tallennettiin onnistuneesti!";
        } else {
            $viesti = "Vuokrauksen tallentaminen epäonnistui: " . $stmt->error;
        }

        $stmt->close();
        }
    }
    }
}
?>

<!DOCTYPE html>
<html lang="fi">
<head>
    <meta charset="UTF-8">
    <title>Lisää vuokraus</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>

<header>
    <h1>Autonvuokraus</h1>
</header>

<nav>
    <a href="../index.php">Etusivu</a>
    <a href="katsele_autoja.php">Autot</a>
    <a href="katsele_asiakkaita.php">Asiakkaat</a>
    <a href="katsele_vuokrauksia.php">Vuokraukset</a>
    <a href="lisaa_asiakas.php">Lisää asiakas</a>
    <a href="lisaa_vuokraus.php">Lisää vuokraus</a>
</nav>

<main>
    <h2>Lisää uusi vuokraus</h2>

    <?php if ($viesti !== "") { ?>
        <p><?= htmlspecialchars($viesti) ?></p>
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
</main>

</body>
</html>
