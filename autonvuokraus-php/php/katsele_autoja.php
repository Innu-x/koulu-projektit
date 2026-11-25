<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

require_once __DIR__ . "/db.php";

$viesti = "";

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["poista_id"])) {

    $poista_id = (int) $_POST["poista_id"];

    // Tarkistetaan, onko autolla vuokrasopimuksia
    $tarkistus = $yhteys->prepare(
        "SELECT id FROM sopimus WHERE autoid = ?"
    );

    $tarkistus->bind_param("i", $poista_id);
    $tarkistus->execute();

    $onko_sopimuksia = $tarkistus->get_result()->num_rows > 0;
    $tarkistus->close();

    if ($onko_sopimuksia) {
        $viesti = "Autoa ei voi poistaa, koska siihen liittyy vuokrasopimuksia.";
    } else {

        // Poistetaan auto tietokannasta
        $poisto = $yhteys->prepare(
            "DELETE FROM auto WHERE id = ?"
        );

        $poisto->bind_param("i", $poista_id);

        if ($poisto->execute()) {
            $viesti = "Auto poistettiin onnistuneesti!";
        } else {
            $viesti = "Auton poistaminen epäonnistui.";
        }

        $poisto->close();
    }
}

// Haetaan kaikki autot tietokannasta
$sql = "SELECT * FROM auto";
$tulos = $yhteys->query($sql);
?>

<!DOCTYPE html>
<html lang="fi">
<head>
    <meta charset="UTF-8">
    <title>Autot</title>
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
</nav>

<main>
    <h2>Autot</h2>
    <p><?php echo htmlspecialchars($viesti); ?></p>

    <table>
        <tr>
            <th>Rekisterinumero</th>
            <th>Valmistaja</th>
            <th>Malli</th>
            <th>Vaihteisto</th>
            <th>Moottori</th>
            <th>Istumapaikat</th>
            <th>Hinta / päivä</th>
            <th>Saatavuus</th>
            <th>Toiminnot</th>
        </tr>

        <?php while ($rivi = $tulos->fetch_assoc()) { ?>
        <tr>
            <td><?= htmlspecialchars($rivi['rekno']) ?></td>
            <td><?= htmlspecialchars($rivi['valmistaja']) ?></td>
            <td><?= htmlspecialchars($rivi['malli']) ?></td>
            <td><?= $rivi['onkoautomaatti'] ? "Automaatti" : "Manuaali" ?></td>
            <td><?= htmlspecialchars($rivi['moottori']) ?></td>
            <td><?= (int)$rivi['istumapaikat'] ?></td>
            <td><?= number_format($rivi['hinta'], 2, ',', ' ') ?> €</td>
            <td><?= $rivi['onkovapaa'] ? "Vapaa" : "Vuokrattu" ?></td>
            <td>
                <form method="POST" onsubmit="return confirm('Haluatko varmasti poistaa tämän auton?');">
                    <input type="hidden" name="poista_id" value="<?= (int)$rivi['id'] ?>">
                    <button type="submit">Poista</button>
                </form>
            </td>
        </tr>
        <?php } ?>

    </table>
</main>

</body>
</html>
