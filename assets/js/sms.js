const smsInput = document.querySelector('#identifier');
const validateBtn = document.querySelector("#submitIdentificationButton");
const phoneInput = document.querySelector('#phone');
const errorBox = document.querySelector('#errorrio');

function RioChecksum(rio, tel) {
    rio = rio.toUpperCase();

    riotel = rio.substr(0, 9) + tel;
    ordre = "ABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789+";
    ccc = rio.substr(9, 12)
    a = b = c = 0;

    for (const ch of riotel) {

        position = ordre.indexOf(ch);

        a = (1 * a + position) % 37;
        b = (2 * b + position) % 37;
        c = (4 * c + position) % 37;
    }

    rioResult = ordre[a] + ordre[b] + ordre[c];
    return rioResult === ccc;
}

smsInput.addEventListener('input', () => {
    const rio = smsInput.value;
    const phone = phoneInput.value;

    if (RioChecksum(rio, phone)) {
        validateBtn.removeAttribute('disabled');
        errorBox.classList.add('hide');
    } else {
        validateBtn.setAttribute('disabled', true);
        errorBox.classList.remove('hide');
    }

    if (rio.length === 0) {
        errorBox.classList.add('hide');
    }
})