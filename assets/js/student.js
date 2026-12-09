'use strict';

// Preview only: no requests, credential storage, or authentication.
(() => {
    const form = document.getElementById('student-login-form');
    if (!form) return;

    const studentId = document.getElementById('student-id');
    const password = document.getElementById('student-password');
    const toggle = document.getElementById('toggle-password');
    const loginButton = document.getElementById('login-button');
    const status = document.getElementById('login-status');
    const fields = [
        { input: studentId, error: document.getElementById('student-id-error') },
        { input: password, error: document.getElementById('password-error') }
    ];

    let hasSubmitted = false;

    function validate(field) {
        // No ID format or password policy is assumed before requirements exist.
        const valid = field.input.value.trim().length > 0;
        field.input.setAttribute('aria-invalid', String(!valid));
        field.error.hidden = valid;
        return valid;
    }

    toggle.hidden = false;
    loginButton.disabled = false;

    toggle.addEventListener('click', () => {
        const reveal = password.type === 'password';
        password.type = reveal ? 'text' : 'password';
        toggle.textContent = reveal ? 'Hide' : 'Show';
        toggle.setAttribute('aria-label', reveal ? 'Hide password' : 'Show password');
        toggle.setAttribute('aria-pressed', String(reveal));
    });

    fields.forEach(field => {
        field.input.addEventListener('blur', () => {
            if (hasSubmitted) validate(field);
        });
        field.input.addEventListener('input', () => {
            if (hasSubmitted) validate(field);
            status.hidden = true;
            status.textContent = '';
        });
    });

    form.addEventListener('submit', event => {
        event.preventDefault();
        hasSubmitted = true;
        status.hidden = true;
        const invalid = fields.filter(field => !validate(field));
        if (invalid.length) {
            invalid[0].input.focus();
            return;
        }
        status.textContent = 'Preview complete. Both fields are filled in. Authentication is not connected, so you have not been logged in.';
        status.hidden = false;
        password.value = '';
        password.type = 'password';
        toggle.textContent = 'Show';
        toggle.setAttribute('aria-label', 'Show password');
        toggle.setAttribute('aria-pressed', 'false');
    });
})();

// Reservation preview is independent of the login form above.
(() => {
    const button = document.getElementById('reserve-book');
    const status = document.getElementById('reservation-status');
    if (!button || !status || Number(button.dataset.available) <= 0) return;

    button.disabled = false;
    button.addEventListener('click', () => {
        status.textContent = 'Preview only. No reservation has been made. Reservation services will be connected later.';
        status.hidden = false;
    });
})();
