<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

require_once __DIR__ . "/db.php";
require_once __DIR__ . "/viestit.php";

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["palauta_id"])) {

    $sopimusid = (int) $_POST["palauta_id"];

    // Haetaan vuokrauksen auton tunniste
    $sql = "SELECT autoid, palautettu FROM sopimus WHERE id = ?";
    $stmt = $yhteys->prepare($sql);
    $stmt->bind_param("i", $sopimusid);
    $stmt->execute();
    $tulos_palautus = $stmt->get_result();
    $sopimus = $tulos_palautus->fetch_assoc();
    $stmt->close();

    if (!$sopimus) {
        $viesti = "Vuokrausta ei löytynyt.";
    } elseif ($sopimus["palautettu"] !== null) {
        $viesti = "Auto on jo palautettu.";
    } else {

        // Merkitään vuokraus palautetuksi
        $sql = "UPDATE sopimus SET palautettu = CURDATE() WHERE id = ?";
        $stmt = $yhteys->prepare($sql);
        $stmt->bind_param("i", $sopimusid);

        if ($stmt->execute()) {

            // Haetaan auton muut palauttamattomat vuokraukset
            $autoid = (int) $sopimus["autoid"];

            $sql = "SELECT COUNT(*) AS maara
                    FROM sopimus
                    WHERE autoid = ?
                    AND palautettu IS NULL";

            $tarkistus = $yhteys->prepare($sql);
            $tarkistus->bind_param("i", $autoid);
            $tarkistus->execute();

            $tulos = $tarkistus->get_result();
            $rivi = $tulos->fetch_assoc();

            $tarkistus->close();

            // Vapautetaan auto vain, jos muita vuokrauksia ei ole
            if ($rivi["maara"] == 0) {
                $sql = "UPDATE auto SET onkovapaa = 1 WHERE id = ?";
                $auto_stmt = $yhteys->prepare($sql);
                $auto_stmt->bind_param("i", $autoid);
                $auto_stmt->execute();
                $auto_stmt->close();
            }

                header("Location: katsele_vuokrauksia.php?viesti=auto_palautettu");
                exit();

        } else {
            $viesti = "Palautuksen tallentaminen epäonnistui.";
        }

        $stmt->close();
    }
}

$sql = "SELECT
            sopimus.id,
            asiakas.etunimi,
            asiakas.sukunimi,
            auto.valmistaja,
            auto.malli,
            auto.rekno,
            auto.hinta,
            sopimus.aloituspvm,
            sopimus.lopetuspvm,
            DATEDIFF(sopimus.lopetuspvm, sopimus.aloituspvm) AS paivat,
            DATEDIFF(sopimus.lopetuspvm, sopimus.aloituspvm) * auto.hinta AS kokonaishinta,
            sopimus.palautettu
        FROM sopimus
        INNER JOIN asiakas ON sopimus.asiakasid = asiakas.id
        INNER JOIN auto ON sopimus.autoid = auto.id
        ORDER BY sopimus.aloituspvm DESC";

$tulos = $yhteys->query($sql);
?>

<!DOCTYPE html>
<html lang="fi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Vuokraukset | AutoHub</title>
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
    <p class="eyebrow">AUTOHUB / VARAUKSET</p>
    <h1>Vuokrausten hallinta</h1>
    <p>Seuraa vuokrauksia ja merkitse autot palautetuiksi.</p>

    <?php if ($viesti !== "") { ?>
        <p class="viesti"><?= htmlspecialchars($viesti) ?></p>
    <?php } ?>

    <div class="table-container">
        <table>
            <tr>
                <th>Asiakas</th>
                <th>Auto</th>
                <th>Rekisterinumero</th>
                <th>Hinta / päivä</th>
                <th>Kokonaishinta</th>
                <th>Alkupäivä</th>
                <th>Loppupäivä</th>
                <th>Palautettu</th>
                <th>Toiminnot</th>
            </tr>

            <?php while ($rivi = $tulos->fetch_assoc()) { ?>
            <tr>
                <td>
                    <?= htmlspecialchars($rivi['etunimi'] . " " . $rivi['sukunimi']) ?>
                </td>
                <td>
                    <?= htmlspecialchars($rivi['valmistaja'] . " " . $rivi['malli']) ?>
                </td>
                <td><?= htmlspecialchars($rivi['rekno']) ?></td>
                <td><?= number_format($rivi["hinta"], 2, ',', ' ') ?> €</td>
                <td><?= number_format($rivi["kokonaishinta"], 2, ',', ' ') ?> €</td>
                <td><?= htmlspecialchars($rivi['aloituspvm']) ?></td>
                <td><?= htmlspecialchars($rivi['lopetuspvm']) ?></td>
                <td>
                    <?= $rivi['palautettu'] ? htmlspecialchars($rivi['palautettu']) : "Ei palautettu" ?>
                </td>
                <td>
                    <?php if ($rivi['palautettu'] === null) { ?>
                        <form method="POST">
                            <input type="hidden" name="palauta_id"
                                   value="<?= (int)$rivi['id'] ?>">
                            <button type="submit">Palauta auto</button>
                        </form>
                    <?php } else { ?>
                        Palautettu
                    <?php } ?>
                </td>
            </tr>
            <?php } ?>
        </table>
    </div>

    <p><a href="lisaa_vuokraus.php">+ Lisää uusi vuokraus</a></p>
</main>

<footer class="site-footer">
    <p>© 2026 AutoHub – Helppoa autonvuokrausta</p>
</footer>

</body>
</html>
