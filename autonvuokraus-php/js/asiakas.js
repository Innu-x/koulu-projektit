// Haetaan asiakaslomakkeen elementit
const asiakasLomake = document.getElementById('asiakaslomake');
const etunimi = document.getElementById('etunimi');
const sukunimi = document.getElementById('sukunimi');
const katuosoite = document.getElementById('katuosoite');
const postitoimipaikka = document.getElementById('postitoimipaikka');
const puhelin = document.getElementById('puhelin');
const syntymaaika = document.getElementById('saika');
const sahkoposti = document.getElementById('email');

// Estetään tulevaisuuden syntymäpäivä
syntymaaika.max = tanaan();
// Tarkistetaan asiakaslomake ennen lähettämistä
asiakasLomake.addEventListener('submit', function(event) {
    const virheet = [];

    if (!etunimi.value.trim()) {
        virheet.push('Anna etunimi.');
    }

    if (!sukunimi.value.trim()) {
        virheet.push('Anna sukunimi.');
    }

    if (!katuosoite.value.trim()) {
        virheet.push('Anna katuosoite.');
    }

    if (!postitoimipaikka.value.trim()) {
        virheet.push('Anna postitoimipaikka.');
    }

    if (!puhelin.value.trim()) {
        virheet.push('Anna puhelinnumero.');
    } else if (!/^[0-9 +]{7,20}$/.test(puhelin.value)) {
        virheet.push('Puhelinnumero ei ole oikean muotoinen.');
    }

    if (!syntymaaika.value) {
        virheet.push('Anna syntymäaika.');
    } else {
        const ikaRaja = new Date();
        ikaRaja.setFullYear(ikaRaja.getFullYear() - 18);

        if (new Date(syntymaaika.value) > ikaRaja) {
            virheet.push('Asiakkaan pitää olla vähintään 18-vuotias.');
        }
    }

    if (!sahkoposti.value.trim()) {
        virheet.push('Anna sähköpostiosoite.');
    } else if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(sahkoposti.value)) {
        virheet.push('Sähköpostiosoite ei ole oikean muotoinen.');
    }

    naytaVirheet(virheet);

    if (virheet.length > 0) {
        event.preventDefault();
    }
});