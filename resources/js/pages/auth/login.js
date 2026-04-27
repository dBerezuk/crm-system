import Validates from "./../../modules/validates";
import Form from "../../modules/form";

const form = document.querySelector('.auth__form'),
    fieldEmail = document.getElementById('email'),
    fieldPassword = document.getElementById('password');

form.addEventListener('submit', (e) => {
    Validates.email(fieldEmail);
    Validates.length(fieldPassword, 8, 32);

    Form.action(e);
});


