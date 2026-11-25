<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

require_once __DIR__ . "/db.php";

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

    <table>
        <tr>
            <th>Etunimi</th>
            <th>Sukunimi</th>
            <th>Katuosoite</th>
            <th>Postitoimipaikka</th>
            <th>Puhelin</th>
            <th>Syntymäaika</th>
            <th>Sähköposti</th>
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
        </tr>
        <?php } ?>
    </table>
</main>

</body>
</html>
