// Palauttaa tämän päivän päivämäärän muodossa YYYY-MM-DD
function tanaan() {
    const paiva = new Date();

    const vuosi = paiva.getFullYear();
    const kuukausi = String(paiva.getMonth() + 1).padStart(2, "0");
    const paivanNumero = String(paiva.getDate()).padStart(2, "0");

    return `${vuosi}-${kuukausi}-${paivanNumero}`;
}
// Laskee kahden päivämäärän väliset päivät (molemmat päivät mukaan lukien)
function paivia(alku, loppu) {
    const alkuPaiva = new Date(alku);
    const loppuPaiva = new Date(loppu);

    const erotus = loppuPaiva - alkuPaiva;
    const paivienMaara = erotus / (1000 * 60 * 60 * 24);

    return paivienMaara + 1;
}
// Muotoilee summan euroiksi
function euroina(summa) {
    return new Intl.NumberFormat("fi-FI", {
        style: "currency",
        currency: "EUR"
    }).format(summa);
}
// Näyttää virheilmoitukset lomakkeella
function naytaVirheet(virheet) {
    const virheKentta = document.getElementById("js-virhe");

    virheKentta.innerHTML = "";

    if (virheet.length > 0) {
        virheet.forEach(function(virhe) {
            const p = document.createElement("p");
            p.textContent = virhe;
            virheKentta.appendChild(p);
        });
    }
}
// Päivittää lopetuspäivän aikaisimman sallitun päivän
function paivitaLopetusMinimi() {
    lopetus.min = aloitus.value || tanaan();

    if (lopetus.value && lopetus.value < lopetus.min) {
        lopetus.value = lopetus.min;
    }
}