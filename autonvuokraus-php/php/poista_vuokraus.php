<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

require_once __DIR__ . "/db.php";
require_once __DIR__ . "/viestit.php";

$virhe = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $id = (int) $_POST["sopimusid"];

    if ($id === 0) {
        $virhe = "Valitse poistettava vuokraus.";
    } else {

        // Haetaan vuokrauksen auton id ja palautustieto
        $haku = $yhteys->prepare(
            "SELECT autoid, palautettu FROM sopimus WHERE id = ?"
        );

        $haku->bind_param("i", $id);
        $haku->execute();
        $sopimus = $haku->get_result()->fetch_assoc();
        $haku->close();

        if (!$sopimus) {
            $virhe = "Vuokrausta ei löytynyt.";
        } else {

            // Jos autoa ei ole palautettu, vapautetaan se
            if ($sopimus["palautettu"] === null) {
                $vapautus = $yhteys->prepare(
                    "UPDATE auto SET onkovapaa = 1 WHERE id = ?"
                );

                $vapautus->bind_param("i", $sopimus["autoid"]);
                $vapautus->execute();
                $vapautus->close();
            }

            // Poistetaan vuokraus
            $poisto = $yhteys->prepare(
                "DELETE FROM sopimus WHERE id = ?"
            );

            if ($poisto->execute()) {
                $poisto->close();

                header("Location: poista_vuokraus.php?viesti=vuokraus_poistettu");
                exit();

            } else {
                $virhe = "Vuokrauksen poistaminen epäonnistui.";
                $poisto->close();
            }
        }
    }
}
// Haetaan vuokraukset pudotusvalikkoon
$vuokraukset = $yhteys->query(
    "SELECT
        sopimus.id,
        auto.valmistaja,
        auto.malli,
        auto.rekno,
        asiakas.etunimi,
        asiakas.sukunimi
     FROM sopimus
     JOIN auto ON sopimus.autoid = auto.id
     JOIN asiakas ON sopimus.asiakasid = asiakas.id
     ORDER BY sopimus.aloituspvm DESC"
);
?>

<!DOCTYPE html>
<html lang="fi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Poista vuokraus | AutoHub</title>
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
        <p class="eyebrow">AUTOHUB / VARAUKSET</p>
        <h1>Poista vuokraus</h1>
        <p>Valitse poistettava vuokraus alla olevasta valikosta.</p>

        <?php if ($virhe !== "") { ?>
            <p class="viesti virhe">
                <?= htmlspecialchars($virhe) ?>
            </p>
        <?php } ?>

        <?php if ($viesti !== "") { ?>
            <p class="viesti">
                <?= htmlspecialchars($viesti) ?>
            </p>
        <?php } ?>

        <form method="POST"
              onsubmit="return confirm('Haluatko varmasti poistaa tämän vuokrauksen?');">

            <label>Poistettava vuokraus:</label>

            <select name="sopimusid" required>
                <option value="0">-- Valitse vuokraus --</option>

                <?php while ($rivi = $vuokraukset->fetch_assoc()) { ?>
                    <option value="<?= (int)$rivi['id'] ?>">
                        <?= htmlspecialchars(
                            $rivi['etunimi'] . " " .
                            $rivi['sukunimi'] . " - " .
                            $rivi['valmistaja'] . " " .
                            $rivi['malli'] . " (" .
                            $rivi['rekno'] . ")"
                        ) ?>
                    </option>
                <?php } ?>
            </select>

            <button type="submit">Poista vuokraus</button>
        </form>

        <p><a href="katsele_vuokrauksia.php">← Takaisin vuokrauksiin</a></p>
    </div>
</main>

<footer class="site-footer">
    <p>© 2026 AutoHub – Helppoa autonvuokrausta</p>
</footer>

</body>
</html>
