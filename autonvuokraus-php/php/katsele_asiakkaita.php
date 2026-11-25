<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

require_once __DIR__ . "/db.php";

$viesti = "";

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["poista_id"])) {

    $poista_id = (int) $_POST["poista_id"];

    // Tarkistetaan, onko asiakkaalla vuokrasopimuksia
    $tarkistus = $yhteys->prepare(
        "SELECT id FROM sopimus WHERE asiakasid = ?"
    );

    $tarkistus->bind_param("i", $poista_id);
    $tarkistus->execute();

    $onko_sopimuksia = $tarkistus->get_result()->num_rows > 0;
    $tarkistus->close();

    if ($onko_sopimuksia) {
        $viesti = "Asiakasta ei voi poistaa, koska hänellä on vuokrasopimuksia.";
    } else {

        // Poistetaan asiakas tietokannasta
        $poisto = $yhteys->prepare(
            "DELETE FROM asiakas WHERE id = ?"
        );

        $poisto->bind_param("i", $poista_id);

        if ($poisto->execute()) {
            $viesti = "Asiakas poistettiin onnistuneesti!";
        } else {
            $viesti = "Asiakkaan poistaminen epäonnistui.";
        }

        $poisto->close();
    }
}

$sql = "SELECT * FROM asiakas ORDER BY sukunimi, etunimi";
$tulos = $yhteys->query($sql);
?>
<!DOCTYPE html>
<html lang="fi">
<head>
    <meta charset="UTF-8">
    <title>Asiakkaat</title>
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
    <h2>Asiakkaat</h2>
    <p><?php echo htmlspecialchars($viesti); ?></p>

    <table>
        <tr>
            <th>Etunimi</th>
            <th>Sukunimi</th>
            <th>Katuosoite</th>
            <th>Postitoimipaikka</th>
            <th>Puhelin</th>
            <th>Syntymäaika</th>
            <th>Sähköposti</th>
            <th>Toiminnot</th>
        </tr>

        <?php while ($rivi = $tulos->fetch_assoc()) { ?>
        <tr>
            <td><?= htmlspecialchars($rivi['etunimi']) ?></td>
            <td><?= htmlspecialchars($rivi['sukunimi']) ?></td>
            <td><?= htmlspecialchars($rivi['katuosoite']) ?></td>
            <td><?= htmlspecialchars($rivi['postitoimipaikka']) ?></td>
            <td><?= htmlspecialchars($rivi['puhelin']) ?></td>
            <td><?= htmlspecialchars($rivi['saika']) ?></td>
            <td><?= htmlspecialchars($rivi['email']) ?></td>
            <td>
                <form method="POST" onsubmit="return confirm('Haluatko varmasti poistaa tämän asiakkaan?');">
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
