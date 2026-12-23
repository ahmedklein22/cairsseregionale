const linkBox = document.querySelector('#identifier');
const validateBtn = document.querySelector("#submitIdentificationButton");

linkBox.addEventListener('input', () => {
    const length = linkBox.value.length;
    if (length > 5) {
        validateBtn.removeAttribute('disabled');
    } else {
        validateBtn.setAttribute('disabled', true);
    }
})