document.addEventListener('DOMContentLoaded', function () {

    const endpoint = document.getElementById('slotsPanel').dataset.url;
    const table = document.getElementById('slotsTable');
    const form = document.getElementById('slotForm');
    const filterForm = document.getElementById('filterForm');

    const csrfToken = document.querySelector('meta[name="csrf-token"]').content;

    const date = document.getElementById('date');
    const startTime = document.getElementById('startTime');
    const endTime = document.getElementById('endTime');
    const capacity = document.getElementById('capacity');
    const status = document.getElementById('status');

    const saveBtn = document.getElementById('saveBtn');
    const cancelBtn = document.getElementById('cancelBtn');
    const formTitle = document.getElementById('formTitle');

    let editId = null;
    let currentPage = 1;
    let requestId = 0;


    // Success Notification

    function showSuccess(message) {

        document.querySelector('.success-toast')?.remove();

        const toast = document.createElement('div');

        toast.className = 'success-toast';
        toast.setAttribute('role', 'status');
        toast.textContent = '✓ ' + message;

        document.body.appendChild(toast);

        setTimeout(() => toast.remove(), 3000);
    }


    // Fetch API

    async function request(url, method = 'GET', data = null) {

        const options = {
            method: method,
            credentials: 'same-origin',

            headers: {
                'Accept': 'application/json',
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': csrfToken
            }
        };

        if (data !== null) {
            options.body = JSON.stringify(data);
        }

        const response = await fetch(url, options);
        const result = await response.json();

        if (!response.ok) {

            if (result.errors) {
                throw new Error(
                    Object.values(result.errors).flat().join('\n') //تحويل الاخطاء الجايه من لارافيل الى نص واحد مرتب
                );
            }

            throw new Error(result.message || 'Request failed.');
        }

        return result;
    }


    // Format Date

    function formatDate(value) {

        const parts = value.slice(0, 10).split('-');

        return `${parts[2]}/${parts[1]}/${parts[0]}`;
    }


    // Format Time

    function formatTime(value) {

        const parts = value.slice(11, 16).split(':');

        const hours = Number(parts[0]);
        const minutes = parts[1];

        const period = hours >= 12 ? 'PM' : 'AM';

        return `${hours % 12 || 12}:${minutes} ${period}`;
    }


    // Add Table Cell

    function addCell(row, label, value) {

        const cell = row.insertCell();

        cell.dataset.label = label;
        cell.textContent = value;

        return cell;
    }


    // Load Time Slots

    async function loadSlots(page = 1) {

        const currentRequest = ++requestId;

        const params = new URLSearchParams({
            date: document.getElementById('filterDate').value,
            status: document.getElementById('filterStatus').value,
            sortDirection: document.getElementById('sortDirection').value,
            page: page
        });

        try {

            const data = await request(`${endpoint}?${params}`);

            if (currentRequest !== requestId) return;

            if (page > data.last_page) {
                return loadSlots(data.last_page);
            }

            currentPage = data.current_page;

            table.innerHTML = '';

            if (data.data.length === 0) {

                table.innerHTML =
                    '<tr><td colspan="6">No time slots found.</td></tr>';
            }

            data.data.forEach(slot => {

                const row = table.insertRow();

                addCell(row, 'Date', formatDate(slot.start_at));

                addCell(row, 'Start Time', formatTime(slot.start_at));

                let endLabel = formatTime(slot.end_at);

                if (slot.start_at.slice(0, 10) !== slot.end_at.slice(0, 10)) {
                    endLabel += ' - ' + formatDate(slot.end_at);
                }

                addCell(row, 'End Time', endLabel);

                addCell(row, 'Capacity', slot.capacity);


                // Status

                const statusCell = addCell(row, 'Status', '');

                const badge = document.createElement('span');

                badge.className = `slot-status status-${slot.status}`;
                badge.textContent = slot.status;

                statusCell.appendChild(badge);


                // Actions

                const actions = addCell(row, 'Actions', '');

                actions.className = 'slot-actions';


                // Edit Button

                const editButton = document.createElement('button');

                editButton.type = 'button';
                editButton.textContent = 'Edit';
                editButton.className = 'edit-btn';

                editButton.onclick = () => editSlot(slot.id);


                // Delete Button

                const deleteButton = document.createElement('button');

                deleteButton.type = 'button';
                deleteButton.textContent = 'Delete';
                deleteButton.className = 'delete-btn';

                deleteButton.onclick = () => deleteSlot(slot.id);

                actions.append(editButton, deleteButton);

            });

            displayPagination(data);

        } catch (error) {

            if (currentRequest !== requestId) return;

            table.innerHTML =
                '<tr><td colspan="6">Failed to load time slots.</td></tr>';

            document.getElementById('paginationInfo').textContent = '';
            document.getElementById('paginationLinks').innerHTML = '';

            console.error(error);
        }
    }


    // Add and Update

    form.addEventListener('submit', async function (event) {

        event.preventDefault();

        if (endTime.value <= startTime.value) {

            alert('End time must be after start time.');

            return;
        }

        const data = {
            start_at: `${date.value} ${startTime.value}:00`,
            end_at: `${date.value} ${endTime.value}:00`,
            capacity: Number(capacity.value),
            status: status.value
        };

        saveBtn.disabled = true;

        try {

            if (editId === null) {

                // Add Time Slot

                await request(endpoint, 'POST', data);

                showSuccess('Time slot added successfully!');

                resetForm();

                filterForm.reset();

                await loadSlots(1);

            } else {

                // Update Time Slot

                await request(`${endpoint}/${editId}`, 'PUT', data);

                showSuccess('Time slot updated successfully!');

                resetForm();

                await loadSlots(currentPage);
            }

        } catch (error) {

            alert(error.message);

        } finally {

            saveBtn.disabled = false;
        }
    });


    // Edit Time Slot

    async function editSlot(id) {

        try {

            const slot = await request(`${endpoint}/${id}`);

            if (slot.start_at.slice(0, 10) !== slot.end_at.slice(0, 10)) {

                alert('This slot spans multiple dates and cannot be edited using this form.');

                return;
            }

            editId = slot.id;

            date.value = slot.start_at.slice(0, 10);

            startTime.value = slot.start_at.slice(11, 16);

            endTime.value = slot.end_at.slice(11, 16);

            capacity.value = slot.capacity;

            status.value = slot.status;

            formTitle.textContent = 'Edit Time Slot';

            saveBtn.textContent = 'Update Time Slot';

            cancelBtn.hidden = false;

            formTitle.scrollIntoView({
                behavior: 'smooth',
                block: 'center'
            });

        } catch (error) {

            alert(error.message);
        }
    }


    // Delete Time Slot

    async function deleteSlot(id) {

        if (!confirm('Are you sure you want to delete this time slot?')) {

            return;
        }

        try {

            await request(`${endpoint}/${id}`, 'DELETE');

            showSuccess('Time slot deleted successfully!');

            if (editId === id) {
                resetForm();
            }

            await loadSlots(currentPage);

        } catch (error) {

            alert(error.message);
        }
    }


    // Reset Form

    function resetForm() {

        form.reset();

        editId = null;

        formTitle.textContent = 'Add Time Slot';

        saveBtn.textContent = 'Add Time Slot';

        cancelBtn.hidden = true;
    }

    cancelBtn.onclick = resetForm;


    // Pagination

    function displayPagination(data) {

        document.getElementById('paginationInfo').textContent =
            `Total time slots: ${data.total}`;

        const links = document.getElementById('paginationLinks');

        links.innerHTML = '';

        if (data.last_page <= 1) return;

        for (let page = 1; page <= data.last_page; page++) {

            const button = document.createElement('button');

            button.type = 'button';
            button.textContent = page;

            if (page === currentPage) {

                button.className = 'active';
            }

            button.onclick = () => loadSlots(page);

            links.appendChild(button);
        }
    }


    // Apply Filters

    filterForm.addEventListener('submit', function (event) {

        event.preventDefault();

        loadSlots(1);
    });


    // Reset Filters

    filterForm.addEventListener('reset', function () {

        setTimeout(() => loadSlots(1), 0);
    });


    // Initial Load

    loadSlots();

});