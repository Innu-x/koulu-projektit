<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

require_once __DIR__ . "/db.php";

$sql = "SELECT
            sopimus.id,
            asiakas.etunimi,
            asiakas.sukunimi,
            auto.valmistaja,
            auto.malli,
            auto.rekno,
            sopimus.aloituspvm,
            sopimus.lopetuspvm,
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
    <title>Vuokraukset</title>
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
</nav>

<main>
    <h2>Vuokraukset</h2>

    <table>
        <tr>
            <th>Asiakas</th>
            <th>Auto</th>
            <th>Rekisterinumero</th>
            <th>Alkupäivä</th>
            <th>Loppupäivä</th>
            <th>Palautettu</th>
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
            <td><?= htmlspecialchars($rivi['aloituspvm']) ?></td>
            <td><?= htmlspecialchars($rivi['lopetuspvm']) ?></td>
            <td>
                <?= $rivi['palautettu'] ? htmlspecialchars($rivi['palautettu']) : "Ei palautettu" ?>
            </td>
        </tr>
        <?php } ?>
    </table>
</main>

</body>
</html>
