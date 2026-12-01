
<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

require_once __DIR__ . "/db.php";
require_once __DIR__ . "/viestit.php";

$virhe = "";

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
        $virhe = "Asiakasta ei voi poistaa, koska hänellä on vuokrasopimuksia.";
    } else {

        // Poistetaan asiakas tietokannasta
        $poisto = $yhteys->prepare(
            "DELETE FROM asiakas WHERE id = ?"
        );

        $poisto->bind_param("i", $poista_id);

        if ($poisto->execute()) {
            $poisto->close();
            header("Location: katsele_asiakkaita.php?viesti=asiakas_poistettu");
            exit();
        } else {
            $virhe = "Asiakkaan poistaminen epäonnistui.";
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
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Asiakkaat | AutoHub</title>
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
    <p class="eyebrow">AUTOHUB / ASIAKASTIEDOT</p>
    <h1>Asiakkaat</h1>
    <p>Hallitse autonvuokrauksen asiakastietoja.</p>

    <?php if ($viesti !== "") { ?>
        <p class="viesti"><?= htmlspecialchars($viesti) ?></p>
    <?php } ?>

    <?php if ($virhe !== "") { ?>
        <p class="viesti"><?= htmlspecialchars($virhe) ?></p>
    <?php } ?>

    <div class="table-container">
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
                    <form method="POST"
                          onsubmit="return confirm('Haluatko varmasti poistaa tämän asiakkaan?');">
                        <input type="hidden" name="poista_id"
                               value="<?= (int)$rivi['id'] ?>">
                        <button type="submit">Poista</button>
                    </form>
                </td>
            </tr>
            <?php } ?>
        </table>
    </div>

    <p><a href="lisaa_asiakas.php">+ Lisää uusi asiakas</a></p>
</main>

<footer class="site-footer">
    <p>© 2026 AutoHub – Helppoa autonvuokrausta</p>
</footer>

</body>
</html>
