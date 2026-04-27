import Validates from "./../../modules/validates";
import Form from "./../../modules/form";

const form = document.querySelector('.customer-edit'),
      fieldTitle = document.getElementById('field-title'),
      fieldEmail = document.getElementById('field-email'),
      logoCompanyImg    = document.getElementById('customer-logo__img'),
      logoCompanyUpload = document.getElementById('customer-logo__file');

logoCompanyUpload.addEventListener('change', (e) => {
    const file = e.target.files[0];
    const url = URL.createObjectURL(file);

    logoCompanyImg.src = url;
});      

form.addEventListener('submit', (e) => {
    Validates.empty(fieldTitle);
    Validates.email(fieldEmail);

    Form.action(e);
});