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

// Catalog filtering only reads rendered mock records; no network requests.
(() => {
    const form = document.getElementById('catalog-filters');
    if (!form) return;

    const search = document.getElementById('catalog-search');
    const category = document.getElementById('catalog-category');
    const clear = document.getElementById('catalog-clear');
    const count = document.getElementById('catalog-result-count');
    const empty = document.getElementById('catalog-empty');
    const entries = Array.from(document.querySelectorAll('.catalog-entry'));
    const normalize = value => value.normalize('NFKD').replace(/[\u0300-\u036f]/g, '').toLocaleLowerCase().trim();
    const records = entries.map(element => ({
        element,
        title: normalize(element.dataset.title),
        author: normalize(element.dataset.author),
        category: element.dataset.category
    }));

    function filterBooks() {
        const query = normalize(search.value);
        let visible = 0;
        records.forEach(record => {
            const matches = (!query || record.title.includes(query) || record.author.includes(query))
                && (!category.value || record.category === category.value);
            record.element.hidden = !matches;
            if (matches) visible += 1;
        });
        count.textContent = `${visible} ${visible === 1 ? 'book' : 'books'}${query || category.value ? ` of ${records.length}` : ''}`;
        empty.hidden = visible !== 0;
        clear.hidden = search.value.length === 0 && category.value === '';
    }

    search.disabled = false;
    category.disabled = false;
    form.querySelector('[type="submit"]').disabled = false;
    search.addEventListener('input', filterBooks);
    category.addEventListener('change', filterBooks);
    form.addEventListener('submit', event => {
        event.preventDefault();
        filterBooks();
    });
    clear.addEventListener('click', () => {
        search.value = '';
        category.value = '';
        filterBooks();
        search.focus();
    });
    // Include values restored by the browser when navigating back from details.
    window.addEventListener('pageshow', filterBooks);
    filterBooks();
})();

// My Reservations uses a single mock account and an isolated in-memory adapter.
(() => {
    const source = document.getElementById('my-reservation-data');
    if (!source) return;
    const seed = JSON.parse(source.textContent);
    let records = seed.reservations.filter(record => record.studentId === seed.studentId);
    const repository = {
        list: () => records.map(record => ({ ...record })),
        find: id => records.find(record => record.id === id),
        cancel(id) {
            const record = this.find(id);
            if (!record) throw new Error('This reservation could not be found.');
            if (record.status !== 'Pending') throw new Error('Only Pending reservations can be cancelled.');
            records = records.map(current => current.id === id ? { ...current, status: 'Cancelled' } : current);
        }
    };
    const get = id => document.getElementById(id);
    const escape = value => String(value).replace(/[&<>"']/g, character => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[character]));
    const normalize = value => value.normalize('NFKD').replace(/[\u0300-\u036f]/g, '').toLowerCase().trim();
    const dates = new Intl.DateTimeFormat('en', { timeZone: 'Asia/Manila', month: 'short', day: 'numeric', year: 'numeric' });
    const times = new Intl.DateTimeFormat('en', { timeZone: 'Asia/Manila', hour: 'numeric', minute: '2-digit' });
    const search = get('my-reservation-search');
    const filter = get('my-reservation-filter-status');
    const dialog = get('my-reservation-cancel-dialog');
    const panel = get('my-reservation-detail');
    const bookFor = record => seed.books.find(book => book.id === record.bookId);
    const statusMarkup = status => `<span class="my-reservation-state my-reservation-state--${status.toLowerCase()}">${escape(status)}</span>`;
    const cancelButton = record => record.status === 'Pending' ? `<button class="my-reservation-action is-cancel" type="button" data-my-cancel="${escape(record.id)}" aria-label="Cancel reservation ${escape(record.id)}">Cancel Reservation</button>` : '';
    let selectedId = null;
    let cancellingId = null;
    let returnFocus = null;
    function announce(message) { get('my-reservation-feedback').textContent = message; get('my-reservation-feedback').hidden = false; }
    function renderDetails() {
        const record = repository.find(selectedId);
        panel.hidden = !record;
        if (!record) return;
        const book = bookFor(record);
        get('my-reservation-detail-title').textContent = record.id;
        const fields = [['Book title', book.title], ['Author', book.author], ['ISBN', book.isbn], ['Category', book.category], ['Requested (Philippine time)', `${dates.format(new Date(record.requestedAt))}, ${times.format(new Date(record.requestedAt))}`], ['Copies requested', '1']];
        get('my-reservation-detail-content').innerHTML = `<dl class="my-reservation-detail-grid">${fields.map(([label, value]) => `<div><dt>${label}</dt><dd>${escape(value)}</dd></div>`).join('')}<div><dt>Status</dt><dd>${statusMarkup(record.status)}</dd></div></dl><a class="catalog-details-link" href="book-details.php?id=${book.id}">View Book Details</a><div class="my-reservation-actions">${cancelButton(record)}</div>`;
    }
    function render() {
        const all = repository.list();
        const metrics = [['Total', all.length], ...['Pending', 'Approved', 'Rejected'].map(status => [status, all.filter(record => record.status === status).length])];
        get('my-reservation-summary').innerHTML = metrics.map(([label, value]) => `<div><dt>${label}</dt><dd>${value}</dd></div>`).join('');
        const query = normalize(search.value);
        const filtered = all.filter(record => (!filter.value || record.status === filter.value) && (!query || [record.id, bookFor(record).title, bookFor(record).author].some(value => normalize(value).includes(query)))).sort((a, b) => b.requestedAt.localeCompare(a.requestedAt));
        get('my-reservation-list').innerHTML = filtered.map(record => {
            const book = bookFor(record);
            return `<li class="my-reservation-entry"><article aria-labelledby="my-book-${escape(record.id)}"><div class="detail-cover detail-cover--${escape(book.cover)}" role="img" aria-label="Illustrative cover of ${escape(book.title)}"><span class="detail-cover-title" aria-hidden="true">${escape(book.title)}</span><span class="detail-cover-art" aria-hidden="true"></span><span class="detail-cover-author" aria-hidden="true">${escape(book.author)}</span></div><div class="my-reservation-book"><h2 id="my-book-${escape(record.id)}">${escape(book.title)}</h2><p class="my-reservation-author">${escape(book.author)}</p><div class="my-reservation-reference"><span>${escape(record.id)}</span><time datetime="${escape(record.requestedAt)}">${escape(dates.format(new Date(record.requestedAt)))}</time></div></div><div class="my-reservation-entry-status">${statusMarkup(record.status)}<div class="my-reservation-actions"><button id="my-view-${escape(record.id)}" class="my-reservation-action" type="button" data-my-view="${escape(record.id)}" aria-label="View reservation ${escape(record.id)}">View Details</button>${cancelButton(record)}</div></div></article></li>`;
        }).join('');
        get('my-reservation-count').textContent = `${filtered.length} of ${all.length} reservations${filter.value ? ` · ${filter.value}` : ''}`;
        get('my-reservation-empty').hidden = filtered.length !== 0;
        get('my-reservation-empty-title').textContent = all.length === 0 ? 'No reservations yet.' : 'No matching reservations.';
        get('my-reservation-empty-message').textContent = all.length === 0 ? 'Your book requests will appear here.' : 'Try another title, author, or reservation ID, or clear your filters.';
        get('my-reservation-clear').hidden = search.value === '' && filter.value === '';
        renderDetails();
    }
    function onAction(event) {
        const view = event.target.closest('[data-my-view]');
        if (view) { selectedId = view.dataset.myView; renderDetails(); get('my-reservation-detail-title').focus(); return; }
        const trigger = event.target.closest('[data-my-cancel]');
        if (!trigger) return;
        const record = repository.find(trigger.dataset.myCancel);
        if (!record || record.status !== 'Pending') { announce('Only Pending reservations can be cancelled.'); return; }
        cancellingId = record.id;
        returnFocus = trigger;
        get('my-reservation-cancel-description').textContent = `${record.id} · ${bookFor(record).title}. This will cancel your pending request. It cannot be undone in this preview.`;
        get('my-reservation-cancel-error').hidden = true;
        dialog.showModal();
        get('my-reservation-keep').focus();
    }
    search.disabled = false; filter.disabled = false;
    search.addEventListener('input', render);
    filter.addEventListener('change', render);
    get('my-reservation-filters').addEventListener('submit', event => { event.preventDefault(); render(); });
    get('my-reservation-clear').addEventListener('click', () => { search.value = ''; filter.value = ''; render(); search.focus(); });
    get('my-reservation-list').addEventListener('click', onAction);
    get('my-reservation-detail-content').addEventListener('click', onAction);
    get('my-reservation-detail-close').addEventListener('click', () => { const trigger = get(`my-view-${selectedId}`); selectedId = null; panel.hidden = true; (trigger || search).focus(); });
    get('my-reservation-keep').addEventListener('click', () => dialog.close());
    dialog.addEventListener('close', () => {
        cancellingId = null;
        (returnFocus && returnFocus.isConnected ? returnFocus : (selectedId ? get('my-reservation-detail-title') : search)).focus();
    });
    get('my-reservation-confirm').addEventListener('click', () => {
        if (!cancellingId) return;
        const id = cancellingId;
        try {
            repository.cancel(id);
            render(); dialog.close();
            announce(`${id} cancelled. Your reservation summary has been updated. This change is limited to this preview.`);
        } catch (error) { get('my-reservation-cancel-error').textContent = error.message; get('my-reservation-cancel-error').hidden = false; }
    });
    render();
})();

// Shared navbar: mobile disclosure plus native account dropdown behavior.
(() => {
    const navbar = document.querySelector('[data-student-navbar]');
    if (!navbar) return;
    const toggle = navbar.querySelector('.student-navbar-toggle');
    const links = navbar.querySelector('.student-navbar-links');
    const account = navbar.querySelector('.student-account-dropdown');
    const summary = account.querySelector('summary');
    const mobile = window.matchMedia('(max-width: 760px)');

    function setMenuOpen(open) {
        navbar.classList.toggle('is-menu-open', open);
        toggle.setAttribute('aria-expanded', String(open));
        if (!open) account.open = false;
    }
    toggle.hidden = false;
    navbar.setAttribute('data-navigation-ready', '');
    toggle.addEventListener('click', () => setMenuOpen(toggle.getAttribute('aria-expanded') !== 'true'));
    document.addEventListener('click', event => {
        if (!account.contains(event.target)) account.open = false;
        if (mobile.matches && !navbar.contains(event.target)) setMenuOpen(false);
    });
    account.addEventListener('focusout', event => {
        if (!account.contains(event.relatedTarget)) account.open = false;
    });
    navbar.addEventListener('keydown', event => {
        if (event.key !== 'Escape') return;
        if (account.open) { account.open = false; summary.focus(); event.preventDefault(); }
        else if (mobile.matches && toggle.getAttribute('aria-expanded') === 'true') {
            setMenuOpen(false); toggle.focus(); event.preventDefault();
        }
    });
    links.addEventListener('click', event => {
        if (event.target.closest('a') && mobile.matches) setMenuOpen(false);
    });
    mobile.addEventListener('change', () => {
        const focusInsideLinks = links.contains(document.activeElement);
        setMenuOpen(false);
        if (mobile.matches && focusInsideLinks) toggle.focus();
    });
})();
