import Form from './form';

class Validates {
    constructor() {}
    static empty(field) {
        !field.value.trim().length ? Form.error(field, true) : Form.error(field, false);
    }
    static email(field) {
        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

        !emailRegex.test(field.value) ? Form.error(field, true) : Form.error(field, false);
    }
    static length(field, min, max) {
        const value = field.value.trim().length;

        value < min || value > max ? Form.error(field, true) : Form.error(field, false);
    }
    static verification(field_1, field_2) {
        field_1.value !== field_2.value ? Form.error(field_2, true) : Form.error(field_2, false);
    }
}

export default Validates;
