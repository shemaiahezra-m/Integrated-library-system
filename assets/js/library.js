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

// Book management: an in-memory adapter keeps future API replacement localized.
(() => {
    const source = document.getElementById('management-mock-data');
    if (!source) return;
    let records = JSON.parse(source.textContent);
    let nextId = Math.max(0, ...records.map(book => book.id)) + 1;
    const repository = {
        list: () => records.map(book => ({ ...book })),
        save(book) {
            if (book.id === null) {
                records.push({ ...book, id: nextId++, available: book.total, cover: 'reading' });
            } else {
                records = records.map(current => current.id === book.id
                    ? { ...current, ...book, available: book.total - (current.total - current.available) }
                    : current);
            }
        },
        remove(id) { records = records.filter(book => book.id !== id); }
    };
    const get = id => document.getElementById(id);
    const search = get('management-search');
    const category = get('management-category');
    const rows = get('management-book-rows');
    const count = get('management-result-count');
    const empty = get('management-empty');
    const status = get('book-management-status');
    const editor = get('book-editor');
    const form = get('book-editor-form');
    const deletion = get('book-delete-dialog');
    const keys = ['title', 'author', 'isbn', 'publisher', 'year', 'category', 'description', 'total'];
    let editingId = null;
    let deletingId = null;
    let submitted = false;
    let returnFocus = null;
    const normalize = value => value.normalize('NFKD').replace(/[\u0300-\u036f]/g, '').toLowerCase().trim();
    const normalizeIsbn = value => value.replace(/[\s-]/g, '').toUpperCase();
    const escape = value => String(value).replace(/[&<>"']/g, character => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[character]));
    function announce(message) {
        status.textContent = message;
        status.hidden = false;
    }
    function render() {
        const all = repository.list();
        const previousCategory = category.value;
        const categories = [...new Set(all.map(book => book.category))].sort();
        if (previousCategory && !categories.includes(previousCategory)) categories.push(previousCategory);
        category.innerHTML = '<option value="">All categories</option>' + categories.map(value => `<option value="${escape(value)}">${escape(value)}</option>`).join('');
        category.value = previousCategory;
        const query = normalize(search.value);
        const isbnQuery = normalizeIsbn(search.value);
        const filtered = all.filter(book => (!category.value || book.category === category.value)
            && (!query || normalize(book.title).includes(query) || normalize(book.author).includes(query)
                || (isbnQuery.length > 0 && normalizeIsbn(book.isbn).includes(isbnQuery))));
        rows.innerHTML = filtered.map(book => `<tr>
            <th scope="row"><div class="management-book-identity"><span class="management-mini-cover ${book.cover === 'landscape' ? 'is-landscape' : ''}" role="img" aria-label="Illustrative cover of ${escape(book.title)}"><span aria-hidden="true">${escape(book.title)}</span></span><span><span class="management-book-title">${escape(book.title)}</span><span class="management-book-author">${escape(book.author)}</span></span></div></th>
            <td class="management-isbn">${escape(book.isbn)}</td>
            <td>${escape(book.category)}<span class="management-copy-status">${book.year}</span></td>
            <td>${book.total}</td><td>${book.available}<span class="management-copy-status ${book.available === 0 ? 'management-no-copies' : ''}">${book.available > 0 ? 'Available' : 'Unavailable'}</span></td>
            <td><div class="management-row-actions"><button type="button" data-edit-book="${book.id}" aria-label="Edit ${escape(book.title)}">Edit</button><button type="button" class="management-delete" data-delete-book="${book.id}" aria-label="Delete ${escape(book.title)}">Delete</button></div></td>
        </tr>`).join('');
        count.textContent = `${filtered.length} of ${all.length} ${all.length === 1 ? 'book' : 'books'}`;
        get('management-table-wrap').hidden = filtered.length === 0;
        empty.hidden = filtered.length !== 0;
        get('management-empty-title').textContent = all.length === 0 ? 'No books registered.' : 'No matching books.';
        get('management-empty-message').textContent = all.length === 0 ? 'Add a book to start your collection.' : 'Try another search or clear your filters.';
        get('management-clear').hidden = search.value === '' && category.value === '';
    }
    function clearErrors() {
        keys.forEach(key => {
            get(`book-${key}`).removeAttribute('aria-invalid');
            get(`book-${key}-error`).hidden = true;
        });
    }
    function openEditor(book, trigger) {
        editingId = book ? book.id : null;
        returnFocus = trigger;
        submitted = false;
        form.reset();
        clearErrors();
        keys.forEach(key => { get(`book-${key}`).value = book ? String(book[key]) : ''; });
        get('book-editor-title').textContent = book ? 'Edit Book' : 'Add Book';
        get('book-editor-note').textContent = book
            ? `All fields are required. ${book.total - book.available} copies are currently unavailable; changing the total preserves this count.`
            : 'All fields are required. New copies are available immediately in this preview.';
        editor.showModal();
        get('book-title').focus();
    }
    function validate() {
        const values = Object.fromEntries(keys.map(key => [key, get(`book-${key}`).value.trim()]));
        const errors = {};
        keys.forEach(key => {
            if (!values[key]) errors[key] = 'Complete this field.';
            else if (!get(`book-${key}`).validity.valid) errors[key] = 'Enter a value within the allowed range or length.';
        });
        values.isbn = normalizeIsbn(values.isbn);
        if (!/^(?:\d{13}|\d{9}[\dX])$/.test(values.isbn)) errors.isbn = 'Enter a 10- or 13-character ISBN. Spaces and hyphens are allowed.';
        if (repository.list().some(book => book.id !== editingId && normalizeIsbn(book.isbn) === values.isbn)) errors.isbn = 'A book with this ISBN already exists. Edit that record instead.';
        values.year = Number(values.year);
        values.total = Number(values.total);
        if (!Number.isInteger(values.year) || values.year < 1 || values.year > 9999) errors.year = 'Enter a whole year between 1 and 9999.';
        if (!Number.isInteger(values.total) || values.total < 0 || values.total > 1000000) errors.total = 'Enter a whole copy count between 0 and 1,000,000.';
        const original = repository.list().find(book => book.id === editingId);
        if (original && values.total < original.total - original.available) errors.total = `Total copies cannot be less than the ${original.total - original.available} copies currently unavailable.`;
        keys.forEach(key => {
            get(`book-${key}`).setAttribute('aria-invalid', String(Boolean(errors[key])));
            const error = get(`book-${key}-error`);
            error.textContent = errors[key] || '';
            error.hidden = !errors[key];
        });
        return { values, errors };
    }
    function restoreFocus() {
        // Row buttons are recreated after changes; use the stable Add Book control.
        (returnFocus && returnFocus.isConnected ? returnFocus : get('add-book')).focus();
    }
    get('add-book').disabled = false;
    search.disabled = false;
    category.disabled = false;
    get('add-book').addEventListener('click', event => openEditor(null, event.currentTarget));
    search.addEventListener('input', render);
    category.addEventListener('change', render);
    get('management-filters').addEventListener('submit', event => { event.preventDefault(); render(); });
    get('management-clear').addEventListener('click', () => { search.value = ''; category.value = ''; render(); search.focus(); });
    rows.addEventListener('click', event => {
        const button = event.target.closest('button');
        if (!button) return;
        const id = Number(button.dataset.editBook || button.dataset.deleteBook);
        const book = repository.list().find(record => record.id === id);
        if (!book) return;
        if (button.dataset.editBook) openEditor(book, button);
        else {
            deletingId = id;
            returnFocus = button;
            get('book-delete-description').textContent = `Delete “${book.title}” and its ${book.total} physical copies from this mock collection? This cannot be undone on this page.`;
            deletion.showModal();
            get('book-delete-cancel').focus();
        }
    });
    get('book-editor-cancel').addEventListener('click', () => editor.close());
    get('book-delete-cancel').addEventListener('click', () => deletion.close());
    editor.addEventListener('close', restoreFocus);
    deletion.addEventListener('close', restoreFocus);
    form.addEventListener('input', () => { if (submitted) validate(); });
    form.addEventListener('submit', event => {
        event.preventDefault();
        submitted = true;
        const { values, errors } = validate();
        const firstError = keys.find(key => errors[key]);
        if (firstError) { get(`book-${firstError}`).focus(); return; }
        repository.save({ ...values, id: editingId });
        // Show the saved record even if the previous filters would hide it.
        search.value = ''; category.value = '';
        render();
        editor.close();
        announce(`“${values.title}” ${editingId === null ? 'added' : 'updated'} in this preview. Changes reset on reload.`);
    });
    get('book-delete-confirm').addEventListener('click', () => {
        const book = repository.list().find(record => record.id === deletingId);
        if (!book) return;
        repository.remove(deletingId);
        deletingId = null;
        render();
        deletion.close();
        announce(`“${book.title}” deleted from this preview.`);
    });
    document.querySelectorAll('[data-admin-preview]').forEach(button => {
        button.addEventListener('click', () => announce(`${button.dataset.adminPreview} is not implemented yet.`));
    });
    render();
    if (new URLSearchParams(window.location.search).get('add') === '1') openEditor(null, get('add-book'));
})();

// Physical-copy inventory. Aggregate counts are always derived, never edited.
(() => {
    const source = document.getElementById('inventory-mock-data');
    if (!source) return;
    const seed = JSON.parse(source.textContent);
    const books = seed.books;
    let copies = seed.copies;
    let nextId = Math.max(0, ...copies.map(copy => copy.id)) + 1;
    const statuses = ['Available', 'Borrowed', 'Reserved', 'Unavailable'];
    const editableStatuses = ['Available', 'Unavailable'];
    const repository = {
        copiesFor: bookId => copies.filter(copy => copy.bookId === bookId),
        counts(bookId) {
            const selected = bookId === undefined ? copies : this.copiesFor(bookId);
            return Object.fromEntries([['Total Copies', selected.length], ...statuses.map(status => [status, selected.filter(copy => copy.status === status).length])]);
        },
        add(bookId, quantity, status) {
            if (!books.some(book => book.id === bookId)) throw new Error('Select an existing book.');
            if (!Number.isInteger(quantity) || quantity < 1 || quantity > 100) throw new Error('Enter a whole number of copies between 1 and 100.');
            if (!editableStatuses.includes(status)) throw new Error('New copies must be Available or Unavailable.');
            const added = Array.from({ length: quantity }, () => ({ id: nextId++, bookId, status }));
            copies = [...copies, ...added];
        },
        update(id, status) {
            const copy = copies.find(record => record.id === id);
            if (!copy) throw new Error('This physical copy could not be found.');
            if (!editableStatuses.includes(copy.status) || !editableStatuses.includes(status)) throw new Error('Borrowed and reserved copies must be handled through circulation.');
            if (copy.status === status) throw new Error('Choose a different status before saving.');
            copies = copies.map(record => record.id === id ? { ...record, status } : record);
        }
    };
    const get = id => document.getElementById(id);
    const escape = value => String(value).replace(/[&<>"']/g, character => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[character]));
    const normalize = value => value.normalize('NFKD').replace(/[\u0300-\u036f]/g, '').toLowerCase().trim();
    const isbn = value => value.replace(/[\s-]/g, '');
    const search = get('inventory-search');
    const filter = get('inventory-filter-status');
    const panel = get('inventory-copy-panel');
    const dialog = get('inventory-add-dialog');
    let selectedBookId = null;
    function announce(message) { get('inventory-feedback').textContent = message; get('inventory-feedback').hidden = false; }
    function renderCopies() {
        const book = books.find(record => record.id === selectedBookId);
        panel.hidden = !book;
        if (!book) return;
        const physical = repository.copiesFor(book.id);
        get('inventory-copy-heading').textContent = book.title;
        get('inventory-copy-summary').textContent = `${physical.length} physical copies · ISBN ${book.isbn}`;
        get('inventory-copies-empty').hidden = physical.length !== 0;
        get('inventory-copy-rows').innerHTML = physical.map(copy => {
            const locked = !editableStatuses.includes(copy.status);
            return `<tr><th scope="row">LIB-${String(copy.id).padStart(5, '0')}</th><td><span class="inventory-status inventory-status--${copy.status.toLowerCase()}">${copy.status}</span></td><td>${locked ? '<span class="inventory-locked-note">Managed through circulation</span>' : `<select id="copy-status-${copy.id}" aria-label="New status for copy LIB-${String(copy.id).padStart(5, '0')}">${editableStatuses.map(status => `<option${status === copy.status ? ' selected' : ''}>${status}</option>`).join('')}</select>`}</td><td>${locked ? '—' : `<button class="management-secondary-button" id="copy-save-${copy.id}" type="button" data-copy-update="${copy.id}" aria-label="Save status for copy LIB-${String(copy.id).padStart(5, '0')}">Save status</button>`}</td></tr>`;
        }).join('');
    }
    function render() {
        get('inventory-metrics').innerHTML = Object.entries(repository.counts()).map(([label, value]) => `<div><dt>${label}</dt><dd>${value}</dd></div>`).join('');
        const query = normalize(search.value);
        const isbnQuery = isbn(query);
        const filtered = books.filter(book => (!query || normalize(book.title).includes(query) || (isbnQuery && isbn(book.isbn).includes(isbnQuery))) && (!filter.value || repository.counts(book.id)[filter.value] > 0));
        get('inventory-rows').innerHTML = filtered.map(book => {
            const counts = repository.counts(book.id);
            return `<tr><th scope="row"><span class="inventory-book-title">${escape(book.title)}</span><span class="admin-cell-detail">${escape(book.isbn)}</span></th>${['Total Copies', ...statuses].map(status => `<td>${counts[status]}</td>`).join('')}<td><div class="management-row-actions"><button id="inventory-view-${book.id}" type="button" data-view-copies="${book.id}" aria-label="View physical copies of ${escape(book.title)}">View copies</button></div></td></tr>`;
        }).join('');
        get('inventory-count').textContent = `${filtered.length} of ${books.length} books${filter.value ? ` with ${filter.value.toLowerCase()} copies` : ''} · Counts include all copies`;
        get('inventory-empty').hidden = filtered.length !== 0;
        get('inventory-table-wrap').hidden = filtered.length === 0;
        get('inventory-clear').hidden = search.value === '' && filter.value === '';
        renderCopies();
    }
    search.disabled = false; filter.disabled = false; get('inventory-add').disabled = books.length === 0;
    search.addEventListener('input', render);
    filter.addEventListener('change', render);
    get('inventory-filters').addEventListener('submit', event => { event.preventDefault(); render(); });
    get('inventory-clear').addEventListener('click', () => { search.value = ''; filter.value = ''; render(); search.focus(); });
    get('inventory-rows').addEventListener('click', event => {
        const trigger = event.target.closest('[data-view-copies]');
        if (!trigger) return;
        selectedBookId = Number(trigger.dataset.viewCopies);
        renderCopies();
        get('inventory-copy-heading').focus();
    });
    get('inventory-copy-close').addEventListener('click', () => {
        panel.hidden = true;
        const trigger = get(`inventory-view-${selectedBookId}`);
        selectedBookId = null;
        (trigger || search).focus();
    });
    get('inventory-copy-rows').addEventListener('click', event => {
        const trigger = event.target.closest('[data-copy-update]');
        if (!trigger) return;
        const id = Number(trigger.dataset.copyUpdate);
        try {
            repository.update(id, get(`copy-status-${id}`).value);
            render();
            get(`copy-save-${id}`).focus();
            announce(`Status updated for LIB-${String(id).padStart(5, '0')}. Inventory counts have been recalculated.`);
        } catch (error) { announce(error.message); }
    });
    get('inventory-add-book').innerHTML = books.map(book => `<option value="${book.id}">${escape(book.title)} · ${escape(book.isbn)}</option>`).join('');
    get('inventory-add').addEventListener('click', () => {
        get('inventory-add-form').reset();
        get('inventory-add-error').hidden = true;
        get('inventory-add-quantity').removeAttribute('aria-invalid');
        if (selectedBookId !== null) get('inventory-add-book').value = String(selectedBookId);
        dialog.showModal();
        get('inventory-add-book').focus();
    });
    get('inventory-add-cancel').addEventListener('click', () => dialog.close());
    dialog.addEventListener('close', () => get('inventory-add').focus());
    get('inventory-add-form').addEventListener('submit', event => {
        event.preventDefault();
        const bookId = Number(get('inventory-add-book').value);
        const quantity = Number(get('inventory-add-quantity').value);
        try {
            repository.add(bookId, quantity, get('inventory-add-status').value);
            selectedBookId = bookId;
            render();
            dialog.close();
            announce(`${quantity} physical ${quantity === 1 ? 'copy' : 'copies'} added to ${books.find(book => book.id === bookId).title}. Inventory counts have been recalculated.`);
        } catch (error) {
            get('inventory-add-error').textContent = error.message;
            get('inventory-add-error').hidden = false;
            if (!Number.isInteger(quantity) || quantity < 1 || quantity > 100) {
                get('inventory-add-quantity').setAttribute('aria-invalid', 'true');
                get('inventory-add-quantity').focus();
            } else { get('inventory-add-book').focus(); }
        }
    });
    document.querySelectorAll('[data-admin-preview]').forEach(button => button.addEventListener('click', () => announce(`${button.dataset.adminPreview} is not implemented yet.`)));
    render();
})();

// Reservation requests: Pending -> Approved / Rejected only, with explicit confirmation.
(() => {
    const source = document.getElementById('reservation-mock-data');
    if (!source) return;
    const seed = JSON.parse(source.textContent);
    let records = seed.reservations;
    const states = ['Pending', 'Approved', 'Rejected', 'Cancelled'];
    const repository = {
        list: () => records.map(record => ({ ...record })),
        find: id => records.find(record => record.id === id),
        transition(id, status) {
            const current = this.find(id);
            if (!current) throw new Error('This reservation could not be found.');
            if (current.status !== 'Pending') throw new Error('Only Pending reservations can be approved or rejected.');
            if (!['Approved', 'Rejected'].includes(status)) throw new Error('Choose Approve or Reject for this pending request.');
            records = records.map(record => record.id === id ? { ...record, status } : record);
        }
    };
    const get = id => document.getElementById(id);
    const escape = value => String(value).replace(/[&<>"']/g, character => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[character]));
    const normalize = value => value.normalize('NFKD').replace(/[\u0300-\u036f]/g, '').toLowerCase().trim();
    const dateFormatter = new Intl.DateTimeFormat('en', { timeZone: 'Asia/Manila', month: 'short', day: 'numeric', year: 'numeric' });
    const timeFormatter = new Intl.DateTimeFormat('en', { timeZone: 'Asia/Manila', hour: 'numeric', minute: '2-digit' });
    const bookFor = record => seed.books.find(book => book.id === record.bookId);
    const statusMarkup = status => `<span class="reservation-state reservation-state--${status.toLowerCase()}">${escape(status)}</span>`;
    const search = get('reservation-search');
    const filter = get('reservation-status-filter');
    const panel = get('reservation-detail-panel');
    const dialog = get('reservation-confirm-dialog');
    let selectedId = null;
    let confirmation = null;
    let returnFocus = null;
    function announce(message) { get('reservation-feedback').textContent = message; get('reservation-feedback').hidden = false; }
    function actionButtons(record, detail = false) {
        if (record.status !== 'Pending') return detail ? '<p class="reservation-closed-note">This request has been processed. No further status actions are available.</p>' : '';
        return `<button type="button" class="${detail ? 'library-primary-button' : ''}" data-reservation-id="${escape(record.id)}" data-reservation-action="Approved" aria-label="Approve ${escape(record.id)}">Approve</button><button type="button" class="${detail ? 'management-danger-button' : 'management-delete'}" data-reservation-id="${escape(record.id)}" data-reservation-action="Rejected" aria-label="Reject ${escape(record.id)}">Reject</button>`;
    }
    function renderDetails() {
        const record = repository.find(selectedId);
        panel.hidden = !record;
        if (!record) return;
        const book = bookFor(record);
        get('reservation-detail-title').textContent = record.id;
        const fields = [
            ['Student name', record.studentName], ['Student ID', record.studentId], ['Email', record.email],
            ['Book title', book.title], ['Author', book.author], ['ISBN', book.isbn],
            ['Requested (Philippine time)', `${dateFormatter.format(new Date(record.requestedAt))}, ${timeFormatter.format(new Date(record.requestedAt))}`], ['Copies requested', '1']
        ];
        get('reservation-detail-content').innerHTML = `<dl class="reservation-detail-grid">${fields.map(([label, value]) => `<div><dt>${label}</dt><dd>${escape(value)}</dd></div>`).join('')}<div><dt>Status</dt><dd>${statusMarkup(record.status)}</dd></div></dl><div class="reservation-detail-actions">${actionButtons(record, true)}</div>`;
    }
    function render() {
        const all = repository.list();
        const metrics = [['Total Reservations', all.length], ...states.map(status => [status, all.filter(record => record.status === status).length])];
        get('reservation-metrics').innerHTML = metrics.map(([label, value]) => `<div><dt>${label}</dt><dd>${value}</dd></div>`).join('');
        const query = normalize(search.value);
        const filtered = all.filter(record => (!filter.value || record.status === filter.value) && (!query || [record.id, record.studentName, record.studentId, bookFor(record).title].some(value => normalize(value).includes(query)))).sort((a, b) => b.requestedAt.localeCompare(a.requestedAt));
        get('reservation-rows').innerHTML = filtered.map(record => `<tr><th scope="row">${escape(record.id)}</th><td>${escape(record.studentName)}<span class="admin-cell-detail">${escape(record.studentId)}</span></td><td>${escape(bookFor(record).title)}</td><td><time datetime="${escape(record.requestedAt)}">${escape(dateFormatter.format(new Date(record.requestedAt)))}</time></td><td>${statusMarkup(record.status)}</td><td><div class="management-row-actions"><button id="reservation-view-${escape(record.id)}" type="button" data-reservation-view="${escape(record.id)}" aria-label="View ${escape(record.id)}">Details</button>${actionButtons(record)}</div></td></tr>`).join('');
        get('reservation-result-count').textContent = `${filtered.length} of ${all.length} reservations${filter.value ? ` · ${filter.value}` : ''}`;
        get('reservation-table-wrap').hidden = filtered.length === 0;
        get('reservation-empty').hidden = filtered.length !== 0;
        get('reservation-empty-title').textContent = all.length === 0 ? 'No reservations yet.' : 'No matching reservations.';
        get('reservation-empty-message').textContent = all.length === 0 ? 'Student reservation requests will appear here.' : 'Try another search or clear your filters.';
        get('reservation-clear').hidden = search.value === '' && filter.value === '';
        renderDetails();
    }
    function onAction(event) {
        const view = event.target.closest('[data-reservation-view]');
        if (view) {
            selectedId = view.dataset.reservationView;
            renderDetails();
            get('reservation-detail-title').focus();
            return;
        }
        const action = event.target.closest('[data-reservation-action]');
        if (!action) return;
        const record = repository.find(action.dataset.reservationId);
        const status = action.dataset.reservationAction;
        if (!record || record.status !== 'Pending' || !['Approved', 'Rejected'].includes(status)) {
            announce('Only Pending requests can be approved or rejected.');
            return;
        }
        confirmation = { id: record.id, status };
        returnFocus = action;
        get('reservation-confirm-title').textContent = `${status === 'Approved' ? 'Approve' : 'Reject'} reservation?`;
        get('reservation-confirm-description').textContent = `${record.id} · ${record.studentName} · ${bookFor(record).title}. Change this request from Pending to ${status}? This cannot be undone in this preview.`;
        get('reservation-confirm-error').hidden = true;
        get('reservation-confirm-action').textContent = status === 'Approved' ? 'Approve reservation' : 'Reject reservation';
        get('reservation-confirm-action').className = status === 'Approved' ? 'library-primary-button' : 'management-danger-button';
        dialog.showModal();
        get('reservation-confirm-cancel').focus();
    }
    search.disabled = false; filter.disabled = false;
    search.addEventListener('input', render);
    filter.addEventListener('change', render);
    get('reservation-search-form').addEventListener('submit', event => { event.preventDefault(); render(); });
    get('reservation-clear').addEventListener('click', () => { search.value = ''; filter.value = ''; render(); search.focus(); });
    get('reservation-rows').addEventListener('click', onAction);
    get('reservation-detail-content').addEventListener('click', onAction);
    get('reservation-detail-close').addEventListener('click', () => {
        const trigger = get(`reservation-view-${selectedId}`);
        selectedId = null; panel.hidden = true;
        (trigger || search).focus();
    });
    get('reservation-confirm-cancel').addEventListener('click', () => dialog.close());
    dialog.addEventListener('close', () => {
        confirmation = null;
        (returnFocus && returnFocus.isConnected ? returnFocus : (selectedId ? get('reservation-detail-title') : search)).focus();
    });
    get('reservation-confirm-action').addEventListener('click', () => {
        if (!confirmation) return;
        const { id, status } = confirmation;
        try {
            repository.transition(id, status);
            render();
            dialog.close();
            announce(`${id} ${status.toLowerCase()}. Reservation totals have been updated. This change is limited to this preview.`);
        } catch (error) {
            get('reservation-confirm-error').textContent = error.message;
            get('reservation-confirm-error').hidden = false;
        }
    });
    render();
})();
