class Form {
    constructor() {}
    static error(field, isError) {
        const error = field.parentNode.querySelector('.field__error-icon');

        error.style.opacity = 0;

        if(isError) {
            setTimeout(() => error.style.opacity = 1, 150);
            
            error.classList.add('field__error-icon--active');
        } else {
            error.classList.remove('field__error-icon--active');
        }
    }
    static action(e) {
        const errors = e.target.querySelectorAll('.field__error-icon');
        const isError = Array.from(errors).some(item => item.classList.contains('field__error-icon--active'));

        isError && e.preventDefault();
    }
}

export default Form;