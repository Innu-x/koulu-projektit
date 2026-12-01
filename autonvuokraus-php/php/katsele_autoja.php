
<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

require_once __DIR__ . "/db.php";
require_once __DIR__ . "/viestit.php";

$virhe = "";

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
        $virhe = "Autoa ei voi poistaa, koska siihen liittyy vuokrasopimuksia.";
    } else {

        // Poistetaan auto tietokannasta
        $poisto = $yhteys->prepare(
            "DELETE FROM auto WHERE id = ?"
        );

        $poisto->bind_param("i", $poista_id);

        if ($poisto->execute()) {
            $poisto->close();
            header("Location: katsele_autoja.php?viesti=auto_poistettu");
            exit();
        } else {
            $virhe = "Auton poistaminen epäonnistui.";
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
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Autot | AutoHub</title>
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
    <p class="eyebrow">AUTOHUB / AUTOKALUSTO</p>
    <h1>Autojen hallinta</h1>
    <p>Tutustu autovalikoimaan ja hallitse vuokra-autojasi.</p>

    <?php if ($viesti !== "") { ?>
        <p class="viesti"><?= htmlspecialchars($viesti) ?></p>
    <?php } ?>

    <?php if ($virhe !== "") { ?>
        <p class="viesti"><?= htmlspecialchars($virhe) ?></p>
    <?php } ?>
    <label for="autohaku">Etsi autoa:</label>
    <input type="text" id="autohaku" placeholder="Kirjoita hakusana...">
    <div class="table-container">
        <table>
            <tr>
                <th>Rekisterinumero</th>
                <th>Kuva</th>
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
            <tr class="auto-rivi">
                <td><?= htmlspecialchars($rivi['rekno']) ?></td>

                <td>
                    <?php
                    $kuvat = [
                        "Corolla" => "corolla.jpg",
                        "Octavia" => "octavia.jpg",
                        "Focus" => "focus.jpg",
                        "Yaris" => "yaris.jpg",
                        "320" => "320.jpg",
                        "Qashqai" => "qashqai.jpg",
                        "Ceed" => "ceed.jpg"
                    ];

                    $malli = $rivi['malli'];
                    $kuva = $kuvat[$malli] ?? "";
                    ?>

                    <?php if ($kuva !== "") { ?>
                        <img src="../images/<?= htmlspecialchars($kuva) ?>"
                             alt="<?= htmlspecialchars($malli) ?>"
                             class="auto-kuva">
                    <?php } ?>
                </td>

                <td><?= htmlspecialchars($rivi['valmistaja']) ?></td>
                <td><?= htmlspecialchars($rivi['malli']) ?></td>
                <td><?= $rivi['onkoautomaatti'] ? "Automaatti" : "Manuaali" ?></td>
                <td><?= htmlspecialchars($rivi['moottori']) ?></td>
                <td><?= (int)$rivi['istumapaikat'] ?></td>
                <td><?= number_format($rivi['hinta'], 2, ',', ' ') ?> €</td>
                <td><?= $rivi['onkovapaa'] ? "Vapaa" : "Vuokrattu" ?></td>

                <td>
                    <div class="auto-toiminnot">
                        <a href="muokkaa_auto.php?id=<?= (int)$rivi['id'] ?>"
                        class="btn-muokkaa">Muokkaa</a>

                        <form method="POST"
                            onsubmit="return confirm('Haluatko varmasti poistaa tämän auton?');">
                            <input type="hidden" name="poista_id"
                                value="<?= (int)$rivi['id'] ?>">
                            <input type="submit" value="Poista">
                        </form>
                    </div>
                </td>
            </tr>
            <?php } ?>
        </table>
    <div class="json-paivamaarat">
        <div>
            <label for="json-aloitus">Vuokrauksen aloituspäivä:</label>
            <input type="date" id="json-aloitus">
        </div>

        <div>
            <label for="json-lopetus">Vuokrauksen lopetuspäivä:</label>
            <input type="date" id="json-lopetus">
        </div>
    </div>

    <h2>Autot JSON-haun kautta</h2>
    <div id="json-autot"></div>
    <p><a href="lisaa_auto.php">+ Lisää uusi auto</a></p>
</main>

<footer class="site-footer">
    <p>© 2026 AutoHub – Helppoa autonvuokrausta</p>
</footer>
<script src="../js/autohaku.js"></script>
<script src="../js/autot_json.js"></script>
</body>
</html>
