// All AJAX calls of the page. No jQuery: fetch() does what $.ajax used to do.

const csrfToken = document.querySelector('meta[name="csrf-token"]').content;

const modalElement = document.getElementById('user-modal');
const modal = new bootstrap.Modal(modalElement);
const form = document.getElementById('user-form');
const currentImage = document.getElementById('current-image');
const toast = new bootstrap.Toast(document.getElementById('toast'));

/**
 * Send a request and return the decoded JSON.
 * Throws an Error with the server's message (and field errors) when the status is not 2xx.
 */
async function api(url, { method = 'GET', json, formData } = {}) {
    const options = { method, headers: { 'Accept': 'application/json', 'X-CSRF-Token': csrfToken } };

    if (json !== undefined) {
        options.headers['Content-Type'] = 'application/json';
        options.body = JSON.stringify(json);
    } else if (formData) {
        options.body = formData;   // the browser sets the multipart boundary itself
    }

    const response = await fetch(url, options);
    const data = await response.json().catch(() => ({}));

    if (!response.ok) {
        const error = new Error(data.message || `Request failed (${response.status})`);
        error.fields = data.errors || {};
        throw error;
    }
    return data;
}

function notify(message, type = 'success') {
    const element = document.getElementById('toast');
    element.className = `toast align-items-center border-0 text-bg-${type}`;
    element.querySelector('.toast-body').textContent = message;
    toast.show();
}

// ---- table ----------------------------------------------------------------

const table = new DataTable('#users', {
    serverSide: true,
    processing: true,
    order: [[1, 'asc']],
    // DataTables gives us the paging/sorting/search state, we post it as JSON
    ajax: (params, callback) => {
        api('api/users/list.php', { method: 'POST', json: params })
            .then(callback)
            .catch((error) => notify(error.message, 'danger'));
    },
    columns: [
        {
            data: 'image_url',
            orderable: false,
            render: (url) => {
                if (!url) return '<span class="avatar-placeholder"></span>';
                const img = document.createElement('img');
                img.src = url;
                img.alt = '';
                img.className = 'rounded';
                return img.outerHTML;
            },
        },
        // DataTable.render.text() escapes HTML, so a name like <script> is shown, not run
        { data: 'firstname', render: DataTable.render.text() },
        { data: 'lastname', render: DataTable.render.text() },
        { data: 'email', render: DataTable.render.text() },
        { data: 'age', type: 'string' },   // sorted on the server anyway; keeps the header left-aligned
        {
            data: 'id',
            orderable: false,
            className: 'text-end text-nowrap',
            render: (id) => `
                <button type="button" class="btn btn-sm btn-outline-primary" data-action="edit" data-id="${id}">Edit</button>
                <button type="button" class="btn btn-sm btn-outline-danger" data-action="delete" data-id="${id}">Delete</button>`,
        },
    ],
});

// ---- form -----------------------------------------------------------------

function clearErrors() {
    form.querySelectorAll('.is-invalid').forEach((input) => input.classList.remove('is-invalid'));
}

function showErrors(fields) {
    for (const [name, message] of Object.entries(fields)) {
        const input = form.elements[name];
        if (!input) continue;
        input.classList.add('is-invalid');
        input.parentElement.querySelector('.invalid-feedback').textContent = message;
    }
}

function openForm(title, user = null) {
    form.reset();
    clearErrors();
    form.elements.id.value = user ? user.id : '';
    for (const field of ['firstname', 'lastname', 'email', 'age']) {
        form.elements[field].value = user ? user[field] : '';
    }
    currentImage.classList.toggle('d-none', !user?.image_url);
    currentImage.src = user?.image_url || '';
    document.getElementById('user-modal-title').textContent = title;
    modal.show();
}

document.getElementById('add-user').addEventListener('click', () => openForm('Add user'));

form.addEventListener('submit', async (event) => {
    event.preventDefault();
    clearErrors();

    const button = document.getElementById('save-button');
    button.disabled = true;
    try {
        const result = await api('api/users/save.php', { method: 'POST', formData: new FormData(form) });
        modal.hide();
        notify(result.message);
        table.ajax.reload(null, false);   // false: stay on the current page
    } catch (error) {
        showErrors(error.fields);
        notify(error.message, 'danger');
    } finally {
        button.disabled = false;
    }
});

// ---- edit / delete buttons (one listener for the whole table) --------------

document.querySelector('#users tbody').addEventListener('click', async (event) => {
    const button = event.target.closest('button[data-action]');
    if (!button) return;

    const id = Number(button.dataset.id);

    try {
        if (button.dataset.action === 'edit') {
            openForm('Edit user', await api(`api/users/show.php?id=${id}`));
        } else if (confirm('Delete this user?')) {
            const result = await api('api/users/delete.php', { method: 'POST', json: { id } });
            notify(result.message);
            table.ajax.reload(null, false);
        }
    } catch (error) {
        notify(error.message, 'danger');
    }
});
