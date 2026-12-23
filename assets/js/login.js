const clearBtn = document.querySelector("#clear");
const identifianInput = document.querySelector("#Login-account");
const identifiant = document.querySelector("#identifiant");
const passwordInput = document.querySelector("#Login-password");
const clavier = document.querySelector("#clavier_num");
const validationPassword = document.querySelector("#validation");
const codePersoSection = document.querySelector(".div-code-perso");
const validateCode = document.querySelector("#validate-code");
const clearPassword = document.querySelector("#clear-password");

var loginMask = {
    mask: "00000000000",
}
var loginMask = IMask(identifianInput, loginMask);


clearBtn.addEventListener("click", () => {
    displayLoginSection();
})

identifianInput.addEventListener('input', () => {
    const identifiantLength = identifianInput.value.length;
    if (identifiantLength > 10) {
        validateCode.removeAttribute('disabled');
        identifiant.value = identifianInput.value;
    } else {
        validateCode.setAttribute('disabled', true);
    }
})

validateCode.addEventListener('click', () => {
    displayCodeSection();
})

passwordInput.addEventListener('input', () => {
    clearPassword.classList.remove('hide');

    if (passwordInput.value?.length < 1) {
        clearPassword.classList.add('hide');
    }

    if (passwordInput.value?.length === 6) {
        validationPassword.removeAttribute('disabled');
        validationPassword.focus();
    }
});

clearPassword.addEventListener('click', () => {
    passwordInput.value = "";
    clearPassword.classList.add('hide');
    validationPassword.setAttribute('disabled', true);
})

function displayCodeSection() {
    clavier.classList.remove('hide');
    identifianInput.setAttribute('disabled', true);
    codePersoSection.classList.remove('hide');
    validateCode.classList.add('hide');
    validationPassword.classList.remove('hide');
}


function displayLoginSection() {
    identifianInput.value = "";
    identifianInput.removeAttribute('disabled');
    codePersoSection.classList.add('hide');
    validateCode.classList.remove('hide');
    validateCode.setAttribute('disabled', true);
    clavier.classList.add('hide');
    validationPassword.classList.add('hide');
}

const keyboard = (valeur) => {
    let length = passwordInput.value?.length;
    if (length < 6) {
        passwordInput.value += valeur;
        const event = new Event('input');
        passwordInput.dispatchEvent(event)
    }
}
