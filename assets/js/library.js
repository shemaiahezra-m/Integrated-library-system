'use strict';
(() => {
    const toggle = document.getElementById('admin-password-toggle');
    const password = document.getElementById('admin-password');
    if (!toggle || !password) return;
    toggle.addEventListener('click', () => {
        const visible = password.type === 'password';
        password.type = visible ? 'text' : 'password';
        toggle.textContent = visible ? 'Hide' : 'Show';
        toggle.setAttribute('aria-pressed', String(visible));
    });
})();
