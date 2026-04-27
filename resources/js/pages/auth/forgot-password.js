import Validates from "./../../modules/validates";
import Form from "../../modules/form";

const form = document.querySelector('.auth__form'),
    fieldEmail = document.getElementById('email');

form.addEventListener('submit', (e) => {
    Validates.email(fieldEmail);

    Form.action(e);
});