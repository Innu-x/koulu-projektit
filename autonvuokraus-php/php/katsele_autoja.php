<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

require_once __DIR__ . "/db.php";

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
        </tr>
        <?php } ?>

    </table>
</main>

</body>
</html>
