document.addEventListener('DOMContentLoaded', function () {

    const form = document.getElementById('filterForm');
    const table = document.getElementById('usersTable');
    const endpoint = document.getElementById('usersPanel').dataset.url;
    const info = document.getElementById('paginationInfo');
    const links = document.getElementById('paginationLinks');
    const csrfToken = document.querySelector('meta[name="csrf-token"]').content;

    let currentPage = 1;
    let requestId = 0;

    // Get Users

    async function loadUsers(page = 1) {

        const currentRequest = ++requestId;

        const params = new URLSearchParams({
            search: document.getElementById('search').value,
            role: document.getElementById('role').value,
            status: document.getElementById('status').value,
            sortBy: document.getElementById('sortBy').value,
            sortDirection: document.getElementById('sortDirection').value,
            page: page
        });

        try {

            const response = await fetch(`${endpoint}?${params}`, {
                headers: {
                    'Accept': 'application/json'
                }
            });

            if (!response.ok) {
                throw new Error('Failed to load users.');
            }

            const data = await response.json();

            if (currentRequest !== requestId) return;

            if (page > data.last_page) {
                return loadUsers(data.last_page);
            }

            currentPage = data.current_page;

            displayUsers(data.data);
            displayPagination(data);

        } catch (error) {

            if (currentRequest !== requestId) return;

            table.innerHTML = '<tr><td colspan="7">Failed to load users.</td></tr>';
            info.textContent = '';
            links.innerHTML = '';
        }
    }


    // Display Users

    function displayUsers(users) {

        table.innerHTML = '';

        if (users.length === 0) {
            table.innerHTML = '<tr><td colspan="7">No users found.</td></tr>';
            return;
        }

        users.forEach(user => {

            const row = table.insertRow();

            const values = [
                user.name,
                user.email,
                user.phone,
                user.role
            ];

            values.forEach(value => {
                row.insertCell().textContent = value ?? 'N/A';
            });

            // Status

            const badge = document.createElement('span');

            badge.className = `user-status status-${user.status}`;
            badge.textContent = user.status;

            row.insertCell().appendChild(badge);

            // Created Date

            row.insertCell().textContent = user.created_at
                ? new Date(user.created_at).toLocaleDateString('en-GB')
                : 'N/A';

            // Delete Button

            const button = document.createElement('button');

            button.type = 'button';
            button.textContent = 'Delete';
            button.className = 'delete-btn';

            button.onclick = () => deleteUser(user.id, button);

            row.insertCell().appendChild(button);
        });
    }


    // Delete User

    async function deleteUser(id, button) {

        if (!confirm('Are you sure you want to delete this user?')) {
            return;
        }

        button.disabled = true;

        try {

            const response = await fetch(`${endpoint}/${id}`, {

                method: 'DELETE',

                headers: {
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrfToken
                }
            });

            if (!response.ok) {
                throw new Error('Failed to delete user.');
            }

            await loadUsers(currentPage);

        } catch (error) {

            alert(error.message);

        } finally {

            button.disabled = false;
        }
    }


    // Pagination

    function displayPagination(data) {

        info.textContent = `Total users: ${data.total}`;
        links.innerHTML = '';

        if (data.last_page <= 1) return;

        for (let page = 1; page <= data.last_page; page++) {

            const button = document.createElement('button');

            button.type = 'button';
            button.textContent = page;

            if (page === currentPage) {
                button.className = 'active';
            }

            button.onclick = () => loadUsers(page);

            links.appendChild(button);
        }
    }


    // Apply Filters

    form.addEventListener('submit', function (event) {

        event.preventDefault();

        loadUsers(1);
    });


    // Reset Filters

    form.addEventListener('reset', function () {

        setTimeout(() => loadUsers(1), 0);
    });


    // Initial Load

    loadUsers();

});