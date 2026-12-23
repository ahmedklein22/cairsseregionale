const phoneInput = document.querySelector('#identifier');
const validateBtn = document.querySelector("#submitIdentificationButton");

var phoneMask = {
    mask: "0000000000",
}
var phoneMask = IMask(phoneInput, phoneMask);

phoneInput.addEventListener('input', () => {
    const phoneLength = phoneInput.value.length;
    if (phoneLength == 10) {
        validateBtn.removeAttribute('disabled');
    } else {
        validateBtn.setAttribute('disabled', true);
    }
})