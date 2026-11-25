<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

require_once __DIR__ . "/db.php";

$viesti = "";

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
        $viesti = "Täytä kaikki kentät.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $viesti = "Sähköpostiosoite ei ole oikean muotoinen.";
    } elseif ($saika > date("Y-m-d")) {
        $viesti = "Syntymäaika ei voi olla tulevaisuudessa.";
    }

    if ($viesti === "") {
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
        $viesti = "Asiakas lisättiin onnistuneesti!";
    } else {
        $viesti = "Asiakkaan lisääminen epäonnistui: " . $stmt->error;
    }

    $stmt->close();
    }
}
?>
<!DOCTYPE html>
<html lang="fi">
<head>
    <meta charset="UTF-8">
    <title>Lisää asiakas</title>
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
    <h2>Lisää uusi asiakas</h2>

    <?php if ($viesti !== "") { ?>
        <p><?= htmlspecialchars($viesti) ?></p>
    <?php } ?>

    <form method="POST">
        <label>Etunimi</label>
        <input type="text" name="etunimi" required>

        <label>Sukunimi</label>
        <input type="text" name="sukunimi" required>

        <label>Katuosoite</label>
        <input type="text" name="katuosoite" required>

        <label>Postitoimipaikka</label>
        <input type="text" name="postitoimipaikka" required>

        <label>Puhelin</label>
        <input type="tel" name="puhelin" required>

        <label>Syntymäaika</label>
        <input type="date" name="saika" required>

        <label>Sähköposti</label>
        <input type="text" name="email" required>

        <button type="submit">Lisää asiakas</button>
    </form>
</main>

</body>
</html>
