'use strict';

// Frontend preview only: no credential storage, requests, or authentication.
(() => {
    const form = document.getElementById('admin-login-form');
    if (!form) return;

    const identifier = document.getElementById('admin-identifier');
    const password = document.getElementById('admin-password');
    const toggle = document.getElementById('admin-password-toggle');
    const submit = document.getElementById('admin-sign-in');
    const status = document.getElementById('admin-login-status');
    const fields = [
        { input: identifier, error: document.getElementById('admin-identifier-error') },
        { input: password, error: document.getElementById('admin-password-error') }
    ];
    let hasSubmitted = false;

    function validate(field) {
        // Accept either username or email without assuming an account policy.
        const valid = field.input.value.trim().length > 0;
        field.input.setAttribute('aria-invalid', String(!valid));
        field.error.hidden = valid;
        return valid;
    }

    function setPasswordVisible(visible) {
        password.type = visible ? 'text' : 'password';
        toggle.textContent = visible ? 'Hide' : 'Show';
        toggle.setAttribute('aria-label', visible ? 'Hide password' : 'Show password');
        toggle.setAttribute('aria-pressed', String(visible));
    }

    toggle.hidden = false;
    submit.disabled = false;
    toggle.addEventListener('click', () => setPasswordVisible(password.type === 'password'));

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
        status.textContent = 'Preview complete. Authentication is not connected; you have not been signed in.';
        status.hidden = false;
        password.value = '';
        setPasswordVisible(false);
        // A completed preview starts a new attempt without immediate errors.
        hasSubmitted = false;
        fields.forEach(field => {
            field.input.removeAttribute('aria-invalid');
            field.error.hidden = true;
        });
    });
})();

// Dashboard-only interactions; all management actions remain previews.
(() => {
    const filter = document.getElementById('dashboard-reservation-filter');
    if (!filter) return;
    const rows = Array.from(document.querySelectorAll('[data-reservation-status]'));
    const count = document.getElementById('dashboard-reservation-count');
    const notice = document.getElementById('admin-preview-status');
    function filterReservations() {
        let visible = 0;
        rows.forEach(row => {
            row.hidden = filter.value !== 'all' && row.dataset.reservationStatus !== filter.value;
            if (!row.hidden) visible += 1;
        });
        count.textContent = `${visible} ${visible === 1 ? 'reservation' : 'reservations'} · Mock records`;
    }
    filter.parentElement.hidden = false;
    filter.addEventListener('change', filterReservations);
    document.getElementById('review-pending').addEventListener('click', () => {
        filter.value = 'Pending';
        filterReservations();
        filter.focus({ preventScroll: true });
    });
    document.querySelectorAll('[data-admin-preview]').forEach(button => {
        button.addEventListener('click', () => {
            notice.textContent = `${button.dataset.adminPreview} is not implemented yet. This dashboard uses mock data; no changes have been made.`;
            notice.hidden = false;
        });
    });
    window.addEventListener('pageshow', filterReservations);
    filterReservations();
})();
