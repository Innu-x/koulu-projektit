<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

require_once __DIR__ . "/db.php";
require_once __DIR__ . "/viestit.php";

$virhe = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $etunimi = trim($_POST["etunimi"]);
    $sukunimi = trim($_POST["sukunimi"]);
    $katuosoite = trim($_POST["katuosoite"]);
    $postitoimipaikka = trim($_POST["postitoimipaikka"]);
    $puhelin = trim($_POST["puhelin"]);
    $saika = $_POST["saika"];
    $email = trim($_POST["email"]);
    if (
        $etunimi === "" ||
        $sukunimi === "" ||
        $katuosoite === "" ||
        $postitoimipaikka === "" ||
        $puhelin === "" ||
        $saika === "" ||
        $email === ""
    ) {
        $virhe = "Täytä kaikki kentät.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $virhe = "Sähköpostiosoite ei ole oikean muotoinen.";

    } elseif (!preg_match('/^[0-9 +]{7,20}$/', $puhelin)) {
        $virhe = "Puhelinnumero ei ole oikean muotoinen.";

    } elseif ($saika > date('Y-m-d', strtotime('-18 years'))) {
        $virhe = "Asiakkaan pitää olla vähintään 18-vuotias.";
    }

    if ($virhe === "") {
    $sql = "INSERT INTO asiakas
            (etunimi, sukunimi, katuosoite, postitoimipaikka, puhelin, saika, email)
            VALUES (?, ?, ?, ?, ?, ?, ?)";

    $stmt = $yhteys->prepare($sql);
    $stmt->bind_param(
        "sssssss",
        $etunimi,
        $sukunimi,
        $katuosoite,
        $postitoimipaikka,
        $puhelin,
        $saika,
        $email
    );

    if ($stmt->execute()) {
        $stmt->close();
        header("Location: katsele_asiakkaita.php?viesti=asiakas_lisatty");
        exit();
    } else {
        $virhe = "Asiakkaan lisääminen epäonnistui: " . $stmt->error;
    }

    $stmt->close();
    }
}
?>

<!DOCTYPE html>
<html lang="fi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lisää asiakas | AutoHub</title>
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
        <p class="eyebrow">AUTOHUB / ASIAKASTIEDOT</p>
        <h1>Lisää uusi asiakas</h1>
        <p>Syötä uuden asiakkaan tiedot järjestelmään.</p>

        <?php if ($virhe !== "") { ?>
            <p class="viesti"><?= htmlspecialchars($virhe) ?></p>
        <?php } ?>

        <form method="POST" id="asiakaslomake" novalidate>
            <div id="js-virhe"></div>
            <label>Etunimi</label>
            <input type="text" name="etunimi" id="etunimi" required>

            <label>Sukunimi</label>
            <input type="text" name="sukunimi" id="sukunimi" required>

            <label>Katuosoite</label>
            <input type="text" name="katuosoite" id="katuosoite" required>

            <label>Postitoimipaikka</label>
            <input type="text" name="postitoimipaikka" id="postitoimipaikka" required>

            <label>Puhelin</label>
            <input type="tel" name="puhelin" id="puhelin" required>

            <label>Syntymäaika</label>
            <input type="date" name="saika" id="saika" required>

            <label>Sähköposti</label>
            <input type="email" name="email" id="email" required>

            <button type="submit">Lisää asiakas</button>
        </form>

        <p><a href="katsele_asiakkaita.php">← Takaisin asiakkaisiin</a></p>
    </div>
</main>

<footer class="site-footer">
    <p>© 2026 AutoHub – Helppoa autonvuokrausta</p>
</footer>
<script src="../js/apu.js"></script>
<script src="../js/asiakas.js"></script>
</body>
</html>
