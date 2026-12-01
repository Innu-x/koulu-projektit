
<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

require_once __DIR__ . "/db.php";
require_once __DIR__ . "/viestit.php";

// Haetaan asiakkaat pudotusvalikkoon
$asiakkaat = $yhteys->query(
    "SELECT id, etunimi, sukunimi FROM asiakas ORDER BY sukunimi"
);

$virhe = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $asiakasid = (int) ($_POST["asiakasid"] ?? 0);
    $autoid = (int) ($_POST["autoid"] ?? 0);
    $aloituspvm = $_POST["aloituspvm"] ?? "";
    $lopetuspvm = $_POST["lopetuspvm"] ?? "";

    if ($asiakasid === 0 || $autoid === 0 || $aloituspvm === "" || $lopetuspvm === "") {
        $virhe = "Täytä kaikki kentät.";

    } elseif ($aloituspvm < date("Y-m-d")) {
        $virhe = "Aloituspäivä ei voi olla menneisyydessä.";

    } elseif ($lopetuspvm < $aloituspvm) {
        $virhe = "Loppupäivä ei voi olla ennen alkupäivää.";

    } else {

        // Tarkistetaan, että auto on yleisesti käytettävissä
        $vapaustarkistus = $yhteys->prepare(
            "SELECT id FROM auto WHERE id = ? AND onkovapaa = 1"
        );

        $vapaustarkistus->bind_param("i", $autoid);
        $vapaustarkistus->execute();

        $auto_vapaa = $vapaustarkistus->get_result()->num_rows > 0;
        $vapaustarkistus->close();

        if (!$auto_vapaa) {
            $virhe = "Auto ei ole käytettävissä.";

        } else {

            // Tarkistetaan päällekkäiset vuokraukset
            $sql_tarkistus = "SELECT id FROM sopimus
                                WHERE autoid = ?
                                AND aloituspvm <= ?
                                AND lopetuspvm >= ?
                                AND palautettu IS NULL";

            $tarkistus = $yhteys->prepare($sql_tarkistus);

            $tarkistus->bind_param(
                "iss",
                $autoid,
                $lopetuspvm,
                $aloituspvm
            );

            $tarkistus->execute();

            $varaus_loytyi = $tarkistus->get_result()->num_rows > 0;
            $tarkistus->close();

            if ($varaus_loytyi) {
                $virhe = "Auto on jo varattu kyseiselle ajalle.";

            } else {

                // Tallennetaan uusi vuokraus
                $sql = "INSERT INTO sopimus
                        (asiakasid, autoid, aloituspvm, lopetuspvm)
                        VALUES (?, ?, ?, ?)";

                $stmt = $yhteys->prepare($sql);

                $stmt->bind_param(
                    "iiss",
                    $asiakasid,
                    $autoid,
                    $aloituspvm,
                    $lopetuspvm
                );

                if ($stmt->execute()) {
                    $stmt->close();

                    header("Location: katsele_vuokrauksia.php?viesti=vuokraus_lisatty");
                    exit();

                } else {
                    $virhe = "Vuokrauksen tallentaminen epäonnistui: " . $stmt->error;
                    $stmt->close();
                }
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="fi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Uusi vuokraus | AutoHub</title>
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
        <h1>Uusi vuokraus</h1>
        <p>Valitse asiakas, auto ja vuokrauksen ajankohta.</p>

        <?php if ($viesti !== "") { ?>
            <p class="viesti"><?= htmlspecialchars($viesti) ?></p>
        <?php } ?>

        <?php if ($virhe !== "") { ?>
            <p class="viesti"><?= htmlspecialchars($virhe) ?></p>
        <?php } ?>
    
        <form method="POST" id="vuokrauslomake" novalidate>

            <label>Asiakas</label>
            <select name="asiakasid" id="asiakasid" required>
                <option value="">Valitse asiakas</option>
                <?php while ($asiakas = $asiakkaat->fetch_assoc()) { ?>
                    <option value="<?= $asiakas['id'] ?>">
                        <?= htmlspecialchars($asiakas['etunimi'] . " " . $asiakas['sukunimi']) ?>
                    </option>
                <?php } ?>
            </select>

            <label>Vuokrauksen alkupäivä</label>
            <input type="date" name="aloituspvm" id="aloituspvm" required>

            <label>Vuokrauksen loppupäivä</label>
            <input type="date" name="lopetuspvm" id="lopetuspvm" required>

            <label>Auto</label>
            <select name="autoid" id="autoid" required disabled>
                <option value="">Valitse ensin vuokrauspäivät</option>
            </select>

            <p id="vuokrauksen-hinta">
                Valitse auto ja vuokrauspäivät nähdäksesi hinnan.
            </p>
            <div id="js-virhe"></div>
            <p id="autojen-tila"></p>

            <button type="submit">Tallenna vuokraus</button>

        </form>


        <p><a href="katsele_vuokrauksia.php">← Takaisin vuokrauksiin</a></p>
    </div>
</main>

<footer class="site-footer">
    <p>© 2026 AutoHub – Helppoa autonvuokrausta</p>
</footer>
<script src="../js/apu.js"></script>
<script>
const aloitus = document.querySelector('input[name="aloituspvm"]');
const lopetus = document.querySelector('input[name="lopetuspvm"]');
// Estetään menneiden päivien valitseminen
aloitus.min = tanaan();
lopetus.min = tanaan();
const autoValikko = document.getElementById('autoid');
const autojenTila = document.getElementById('autojen-tila');
const vuokrauksenHinta = document.getElementById('vuokrauksen-hinta');

async function haeVapaatAutot() {
    const alku = aloitus.value;
    const loppu = lopetus.value;

    autoValikko.innerHTML = '<option value="">Valitse auto</option>';
    autoValikko.disabled = true;
    vuokrauksenHinta.textContent =
    'Valitse auto ja vuokrauspäivät nähdäksesi hinnan.';

    if (!alku || !loppu) {
        autojenTila.textContent = 'Valitse molemmat päivämäärät.';
        return;
    }

    if (loppu < alku) {
        autojenTila.textContent = 'Loppupäivä ei voi olla ennen alkupäivää.';
        return;
    }

    autojenTila.textContent = 'Haetaan vapaita autoja...';

    try {
        const vastaus = await fetch(
            'hae_vapaat_autot.php?aloituspvm=' +
            encodeURIComponent(alku) +
            '&lopetuspvm=' +
            encodeURIComponent(loppu)
        );

        if (!vastaus.ok) {
            throw new Error('Auton haku epäonnistui.');
        }

        const autot = await vastaus.json();

        if (autot.length === 0) {
            autojenTila.textContent = 'Valitulle ajalle ei löytynyt vapaita autoja.';
            return;
        }

        autot.forEach(auto => {
            const vaihtoehto = document.createElement('option');
            vaihtoehto.value = auto.id;
            vaihtoehto.textContent =
                auto.valmistaja + ' ' + auto.malli + ' (' + auto.rekno + ')';
            vaihtoehto.dataset.hinta = auto.hinta;
            autoValikko.appendChild(vaihtoehto);
        });

        autoValikko.disabled = false;
        autojenTila.textContent = 'Valitse vapaa auto.';

    } catch (virhe) {
        autojenTila.textContent = 'Auton haussa tapahtui virhe.';
        console.error(virhe);
    }
}
function paivitaVuokrauksenHinta() {
    const alku = aloitus.value;
    const loppu = lopetus.value;
    const valittuAuto = autoValikko.selectedOptions[0];

    if (!alku || !loppu || !autoValikko.value) {
        vuokrauksenHinta.textContent =
            'Valitse auto ja vuokrauspäivät nähdäksesi hinnan.';
        return;
    }

    const paivienMaara = paivia(alku, loppu);

    const paivahinta = Number(valittuAuto.dataset.hinta);
    const kokonaishinta = paivienMaara * paivahinta;

    vuokrauksenHinta.textContent =
        'Vuokrauksen kokonaishinta: ' + euroina(kokonaishinta);
}
aloitus.addEventListener('change', function() {
    paivitaLopetusMinimi();
    haeVapaatAutot();
});

lopetus.addEventListener('change', haeVapaatAutot);
autoValikko.addEventListener('change', paivitaVuokrauksenHinta);
// Haetaan lomakkeen ja asiakasvalikon elementit
const lomake = document.getElementById('vuokrauslomake');
const asiakasValikko = document.getElementById('asiakasid');

// Tarkistetaan lomakkeen tiedot ennen lähettämistä
lomake.addEventListener('submit', function(event) {
    const virheet = [];

    if (!asiakasValikko.value) {
        virheet.push('Valitse asiakas.');
    }

    if (!aloitus.value) {
        virheet.push('Valitse aloituspäivä.');
    }

    if (!lopetus.value) {
        virheet.push('Valitse lopetuspäivä.');
    }

    if (!autoValikko.value) {
        virheet.push('Valitse auto.');
    }

    if (aloitus.value && aloitus.value < tanaan()) {
        virheet.push('Aloituspäivä ei voi olla menneisyydessä.');
    }

    if (aloitus.value && lopetus.value && lopetus.value < aloitus.value) {
        virheet.push('Loppupäivä ei voi olla ennen alkupäivää.');
    }

    naytaVirheet(virheet);

    if (virheet.length > 0) {
        event.preventDefault();
    }
});
</script>
</body>
</html>