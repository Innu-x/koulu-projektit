// Haetaan päivämääräkentät ja tulostusalue
const aloitus = document.getElementById('json-aloitus');
const lopetus = document.getElementById('json-lopetus');
const tulostus = document.getElementById('json-autot');

// Haetaan autot valitun ajanjakson perusteella
function haeAutot() {

    const alkuPaiva = aloitus.value;
    const loppuPaiva = lopetus.value;

    if (alkuPaiva && loppuPaiva && loppuPaiva < alkuPaiva) {
        tulostus.textContent = 'Lopetuspäivä ei voi olla ennen aloituspäivää.';
        return;
    }

    let osoite = '../php/autot_json.php';

    if (alkuPaiva && loppuPaiva) {
        osoite += '?aloitus=' + alkuPaiva + '&lopetus=' + loppuPaiva;
    }

    fetch(osoite)
        .then(function(vastaus) {
            return vastaus.json();
        })
        .then(function(autot) {
            tulostus.innerHTML = '';

            if (autot.length === 0) {
                tulostus.textContent = 'Valitulle ajanjaksolle ei löytynyt vapaita autoja.';
                return;
            }

            autot.forEach(function(auto) {
                const p = document.createElement('p');

                p.textContent =
                    auto.valmistaja + ' ' +
                    auto.malli + ' (' +
                    auto.rekno + ') - ' +
                    auto.hinta + ' €/päivä';

                tulostus.appendChild(p);
            });
        })
        .catch(function(virhe) {
            console.error('Autojen haku epäonnistui:', virhe);
        });
}

// Haetaan kaikki autot sivun avautuessa
haeAutot();

// Haetaan autot uudelleen, kun päivämäärät muuttuvat
aloitus.addEventListener('change', haeAutot);
lopetus.addEventListener('change', haeAutot);