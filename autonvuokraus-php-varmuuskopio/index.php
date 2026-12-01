<!DOCTYPE html>
<html lang="fi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AutoHub – Autonvuokraus</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

    <header class="site-header">
        <a href="index.php" class="logo">AUTO<span>HUB</span></a>

        <nav>
            <a href="index.php" class="active">Etusivu</a>
            <a href="php/katsele_autoja.php">Autot</a>
            <a href="php/lisaa_auto.php">Lisää auto</a>
            <a href="php/katsele_asiakkaita.php">Asiakkaat</a>
            <a href="php/lisaa_asiakas.php">Lisää asiakas</a>
            <a href="php/katsele_vuokrauksia.php">Vuokraukset</a>
            <a href="php/lisaa_vuokraus.php">Uusi vuokraus</a>
            <a href="php/poista_vuokraus.php">Poista vuokraus</a>
        </nav>
    </header>

    <main class="home-page">

        <section class="hero">
            <div class="hero-content">
                <p class="eyebrow">HELPPOA AUTONVUOKRAUSTA</p>

                <h1>Löydä sopiva auto<br>matkallesi.</h1>

                <p class="hero-description">
                    Tutustu autovalikoimaan ja hallitse vuokrauksia
                    helposti yhdessä paikassa.
                </p>

                <a href="php/katsele_autoja.php" class="primary-button">
                    Tutustu autoihin →
                </a>
            </div>

            <div class="hero-background">
            </div>
        </section>

        <section class="quick-links">
            <div class="section-heading">
                <p class="eyebrow">HALLINTA</p>
                <h2>Mitä haluat tehdä?</h2>
                <p>Valitse alta toiminto ja jatka autonvuokrauksen hallintaa.</p>
            </div>

            <div class="action-grid">

                <a href="php/katsele_autoja.php" class="action-card">
                    <span class="card-number">01</span>
                    <span class="card-icon">🚘</span>
                    <h3>Autot</h3>
                    <p>Tarkastele autovalikoimaa ja autojen varaustilannetta.</p>
                    <span class="card-link">Näytä autot →</span>
                </a>

                <a href="php/lisaa_auto.php" class="action-card">
                    <span class="card-number">02</span>
                    <span class="card-icon">＋</span>
                    <h3>Lisää auto</h3>
                    <p>Lisää uusi ajoneuvo vuokraamon valikoimaan.</p>
                    <span class="card-link">Lisää ajoneuvo →</span>
                </a>

                <a href="php/katsele_asiakkaita.php" class="action-card">
                    <span class="card-number">03</span>
                    <span class="card-icon">👤</span>
                    <h3>Asiakkaat</h3>
                    <p>Tarkastele asiakastietoja ja hallitse asiakkaita.</p>
                    <span class="card-link">Näytä asiakkaat →</span>
                </a>

                <a href="php/lisaa_asiakas.php" class="action-card">
                    <span class="card-number">04</span>
                    <span class="card-icon">＋</span>
                    <h3>Lisää asiakas</h3>
                    <p>Tallenna uuden asiakkaan tiedot järjestelmään.</p>
                    <span class="card-link">Lisää asiakas →</span>
                </a>

                <a href="php/katsele_vuokrauksia.php" class="action-card">
                    <span class="card-number">05</span>
                    <span class="card-icon">📋</span>
                    <h3>Vuokraukset</h3>
                    <p>Tarkastele sopimuksia ja merkitse auto palautetuksi.</p>
                    <span class="card-link">Näytä vuokraukset →</span>
                </a>

                <a href="php/lisaa_vuokraus.php" class="action-card">
                    <span class="card-number">06</span>
                    <span class="card-icon">📅</span>
                    <h3>Uusi vuokraus</h3>
                    <p>Tee asiakkaalle uusi autonvuokraus.</p>
                    <span class="card-link">Luo vuokraus →</span>
                </a>

                <a href="php/poista_vuokraus.php" class="action-card">
                    <span class="card-number">07</span>
                    <span class="card-icon">✕</span>
                    <h3>Poista vuokraus</h3>
                    <p>Poista tarpeeton vuokraussopimus.</p>
                    <span class="card-link">Hallitse vuokrauksia →</span>
                </a>

            </div>
        </section>

    </main>

    <footer class="site-footer">
        <p><strong>AutoHub</strong> · Autonvuokraus-sovellus</p>
        <p>© 2026</p>
    </footer>

</body>
</html>
