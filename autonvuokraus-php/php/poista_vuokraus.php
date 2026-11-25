<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

require_once __DIR__ . "/db.php";

$viesti = "";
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

            $poisto->bind_param("i", $id);

            if ($poisto->execute()) {
                $viesti = "Vuokraus poistettiin onnistuneesti!";
            } else {
                $virhe = "Vuokrauksen poistaminen epäonnistui.";
            }

            $poisto->close();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="fi">
<head>
    <meta charset="UTF-8">
    <title>Poista vuokraus</title>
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
    <h2>Poista vuokraus</h2>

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

    <?php
    // Haetaan vuokraukset valikkoon
    $sql = "SELECT s.id, s.aloituspvm, s.lopetuspvm,
                   a.etunimi, a.sukunimi,
                   au.valmistaja, au.malli, au.rekno
            FROM sopimus s
            JOIN asiakas a ON s.asiakasid = a.id
            JOIN auto au ON s.autoid = au.id
            ORDER BY s.aloituspvm DESC";

    $vuokraukset = $yhteys->query($sql);
    ?>

    <form method="POST"
          onsubmit="return confirm('Haluatko varmasti poistaa tämän vuokrauksen?');">

        <p>
            <label>Valitse poistettava vuokraus:</label>

            <select name="sopimusid">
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
        </p>

        <button type="submit">Poista vuokraus</button>
    </form>
</main>

</body>
</html>
