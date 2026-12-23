const emailInput = document.querySelector('#email');
const passwordInput = document.querySelector('#password');
const validateBtn = document.querySelector("#submitIdentificationButton");

emailInput.addEventListener('input', () => triggerValidation(emailInput));
passwordInput.addEventListener('input', () => triggerValidation(passwordInput));

function triggerValidation(input) {
    const emaillength = emailInput.value.length;
    const passwordlength = passwordInput.value.length;

    if (emaillength > 0 && isValidEmail(emailInput.value) && passwordlength > 0 && isValidPassword(passwordInput.value)) {
        validateBtn.removeAttribute('disabled');
    } else {
        validateBtn.setAttribute('disabled', true);
    }
}

function isValidEmail(email) {
    const re = /^(([^<>()[\]\\.,;:\s@"]+(\.[^<>()[\]\\.,;:\s@"]+)*)|(".+"))@((\[[0-9]{1,3}\.[0-9]{1,3}\.[0-9]{1,3}\.[0-9]{1,3}\])|(([a-zA-Z\-0-9]+\.)+[a-zA-Z]{2,}))$/;
    return re.test(String(email).toLowerCase());
}

function isValidPassword(password) {
    return password.length > 0;
}