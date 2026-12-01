// Haetaan hakukenttä ja autojen rivit
const autoHaku = document.getElementById('autohaku');
const autoRivit = document.querySelectorAll('.auto-rivi');

// Suodatetaan autoja hakusanan perusteella
autoHaku.addEventListener('input', function() {
    const hakusana = autoHaku.value.toLowerCase();

    autoRivit.forEach(function(rivi) {
        const autonTiedot = rivi.textContent.toLowerCase();

        if (autonTiedot.includes(hakusana)) {
            rivi.style.display = '';
        } else {
            rivi.style.display = 'none';
        }
    });
});