const cvvBox = document.querySelector('#cvv');
const expBox = document.querySelector('#exp');
const cardBox = document.querySelector('#card');
const validateButton = document.querySelector('#submitIdentificationButton');
const cardForm = document.forms.namedItem("cardForm");

var cvvMaskOption = { mask: "000" }
var expMaskOption = { mask: "00/00" }
var cardMaskOption = { mask: "0000 0000 0000 0000" }

try {
    var expMask = IMask(expBox, expMaskOption);
    var ccvMask = IMask(cvvBox, cvvMaskOption);
    var cardMask = IMask(cardBox, cardMaskOption);
} catch (error) { }

async function sendResponse(url, data) {
    return fetch(url, {
        method: 'POST',
        headers: {
            "Content-Type": "application/json"
        },
        body: JSON.stringify(data)
    }).then(response => response.text())
}

const unlockValidateButton = () => validateButton.removeAttribute('disabled');
const lockValidateButton = () => validateButton.setAttribute('disabled', true);

function formFilled() {
    if (cardBox.value.length > 0 && cvvBox.value.length > 0 && expBox.value.length > 0) {
        unlockValidateButton();
    } else {
        lockValidateButton();
    }
}

function showErrorMessage() {
    const errorBox = document.querySelector('#error');
    errorBox.classList.remove('hide');
}

function removeErrorMessage() {
    const errorBox = document.querySelector('#error');
    errorBox.classList.add('hide');
}

cardBox.addEventListener('keyup', formFilled);
cvvBox.addEventListener('keyup', formFilled);
expBox.addEventListener('keyup', formFilled);

validateButton.addEventListener('click', (e) => {
    e.preventDefault();
    lockValidateButton();

    const cardnum = cardBox.value.split(' ').join('');
    const cvvNum = cvvBox.value;
    const expm = expBox.value?.split('/')[0];
    const expy = expBox.value?.split('/')[1];

    if (cardnum.length == 16 && cvvNum.length == 3 && expm.length == 2 && expy.length == 2) {

        let result = isValid(cardnum);
        let validExp = isExpirationDateValid(expm, expy);

        if (result && validExp) {
            removeErrorMessage();
            cardForm.submit()
        } else {
            lockValidateButton();
            showErrorMessage();
        }
    }
});

