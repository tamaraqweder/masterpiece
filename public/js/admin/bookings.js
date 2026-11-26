document.addEventListener('DOMContentLoaded', function () {

    const endpoint = document.getElementById('bookingsPanel').dataset.url;

    const table = document.getElementById('bookingsTable');

    const filterForm = document.getElementById('filterForm');

    const modal = document.getElementById('bookingModal');

    const details = document.getElementById('bookingDetails');

    const csrfToken = document.querySelector('meta[name="csrf-token"]').content;

    let currentPage = 1;

    let requestId = 0;


    // Success Notification

    function showSuccess(message) {

        document.querySelector('.booking-toast')?.remove();

        const toast = document.createElement('div');

        toast.className = 'booking-toast';

        toast.setAttribute('role', 'status');

        toast.textContent = '✓ ' + message;

        document.body.appendChild(toast);

        setTimeout(() => toast.remove(), 3000);
    }


    // Fetch API

    async function request(url, method = 'GET') {

        const response = await fetch(url, {

            method: method,

            credentials: 'same-origin',

            headers: {
                'Accept': 'application/json',
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': csrfToken
            }
        });

        const result = await response.json();

        if (!response.ok) {

            throw new Error(result.message || 'Request failed.');
        }

        return result;
    }


    // Format Date

    function formatDate(value) {

        if (!value) return '-';

        const parts = value.slice(0, 10).split('-');

        return `${parts[2]}/${parts[1]}/${parts[0]}`;
    }


    // Format Time

    function formatTime(value) {

        if (!value) return '-';

        const parts = value.slice(11, 16).split(':');

        const hours = Number(parts[0]);

        const minutes = parts[1];

        const period = hours >= 12 ? 'PM' : 'AM';

        return `${hours % 12 || 12}:${minutes} ${period}`;
    }


    // Format Price

    function formatPrice(value) {

        if (value === null || value === undefined) return '-';

        return Number(value).toFixed(3) + ' JOD';
    }


    // Add Table Cell

    function addCell(row, label, value) {

        const cell = row.insertCell();

        cell.dataset.label = label;

        cell.textContent = value;

        return cell;
    }


    // Load Bookings

    async function loadBookings(page = 1) {

        const currentRequest = ++requestId;

        const params = new URLSearchParams({

            search: document.getElementById('search').value,

            date: document.getElementById('filterDate').value,

            status: document.getElementById('filterStatus').value,

            sortDirection: document.getElementById('sortDirection').value,

            page: page
        });

        try {

            const data = await request(`${endpoint}?${params}`);

            if (currentRequest !== requestId) return;

            if (page > data.last_page) {

                return loadBookings(data.last_page);
            }

            currentPage = data.current_page;

            table.innerHTML = '';

            if (data.data.length === 0) {

                table.innerHTML =
                    '<tr><td colspan="9">No bookings found.</td></tr>';
            }

            data.data.forEach(booking => {

                const row = table.insertRow();

                const slot = booking.time_slot;

                addCell(
                    row,
                    'Booking No.',
                    booking.booking_number
                );

                addCell(
                    row,
                    'Visitor',
                    booking.user?.name || '-'
                );

                addCell(
                    row,
                    'Date',
                    formatDate(slot?.start_at)
                );

                addCell(
                    row,
                    'Start Time',
                    formatTime(slot?.start_at)
                );

                let endLabel = formatTime(slot?.end_at);

                if (
                    slot?.start_at &&
                    slot?.end_at &&
                    slot.start_at.slice(0, 10) !==
                    slot.end_at.slice(0, 10)
                ) {
                    endLabel += ' - ' + formatDate(slot.end_at);
                }

                addCell(
                    row,
                    'End Time',
                    endLabel
                );

                addCell(
                    row,
                    'Visitors',
                    booking.visitor_count
                );

                addCell(
                    row,
                    'Total Price',
                    formatPrice(booking.total_price)
                );


                // Status

                const statusCell = addCell(row, 'Status', '');

                const badge = document.createElement('span');

                badge.className =
                    `booking-status status-${booking.status}`;

                badge.textContent = booking.status;

                statusCell.appendChild(badge);


                // Actions

                const actions = addCell(row, 'Actions', '');

                actions.className = 'booking-actions';


                // View Button

                const viewButton = document.createElement('button');

                viewButton.type = 'button';

                viewButton.textContent = 'View';

                viewButton.className = 'view-btn';

                viewButton.onclick = () => viewBooking(booking.id);

                actions.appendChild(viewButton);


                // Cancel Button

                if (['confirmed', 'waiting'].includes(booking.status)) {

                    const cancelButton = document.createElement('button');

                    cancelButton.type = 'button';

                    cancelButton.textContent = 'Cancel';

                    cancelButton.className = 'cancel-btn';

                    cancelButton.onclick = () => {

                        cancelBooking(booking.id, cancelButton);
                    };

                    actions.appendChild(cancelButton);
                }

            });

            displayPagination(data);

        } catch (error) {

            if (currentRequest !== requestId) return;

            table.innerHTML =
                '<tr><td colspan="9">Failed to load bookings.</td></tr>';

            document.getElementById('paginationInfo').textContent = '';

            document.getElementById('paginationLinks').innerHTML = '';

            console.error(error);
        }
    }


    // Add Booking Detail

    function addDetail(label, value) {

        const item = document.createElement('div');

        item.className = 'booking-detail-item';

        const title = document.createElement('span');

        title.textContent = label;

        const content = document.createElement('strong');

        content.textContent = value ?? '-';

        item.append(title, content);

        details.appendChild(item);
    }


    // View Booking Details

    async function viewBooking(id) {

        details.textContent = 'Loading...';

        if (!modal.open) {

            modal.showModal();
        }

        try {

            const booking = await request(`${endpoint}/${id}`);

            details.innerHTML = '';

            addDetail('Booking Number', booking.booking_number);

            addDetail('Visitor Name', booking.user?.name);

            addDetail('Email', booking.user?.email);

            addDetail('Phone', booking.user?.phone);

            addDetail(
                'Visit Date',
                formatDate(booking.time_slot?.start_at)
            );

            addDetail(
                'Start Time',
                formatTime(booking.time_slot?.start_at)
            );

            addDetail(
                'End Date',
                formatDate(booking.time_slot?.end_at)
            );

            addDetail(
                'End Time',
                formatTime(booking.time_slot?.end_at)
            );

            addDetail('Visitor Count', booking.visitor_count);

            addDetail('Total Price', formatPrice(booking.total_price));

            addDetail('Status', booking.status);

            addDetail(
                'Check-in Time',
                booking.check_in_time
                    ? formatDate(booking.check_in_time) + ' ' +
                      formatTime(booking.check_in_time)
                    : '-'
            );

            addDetail(
                'Entry Time',
                booking.entry_time
                    ? formatDate(booking.entry_time) + ' ' +
                      formatTime(booking.entry_time)
                    : '-'
            );

            addDetail(
                'Completion Time',
                booking.completion_time
                    ? formatDate(booking.completion_time) + ' ' +
                      formatTime(booking.completion_time)
                    : '-'
            );

            addDetail(
                'Cancellation Time',
                booking.cancellation_time
                    ? formatDate(booking.cancellation_time) + ' ' +
                      formatTime(booking.cancellation_time)
                    : '-'
            );

        } catch (error) {

            details.textContent = error.message;
        }
    }


    // Close Modal

    document.getElementById('closeModal').onclick = () => {

        modal.close();
    };

    document.getElementById('closeDetails').onclick = () => {

        modal.close();
    };


    // Cancel Booking

    async function cancelBooking(id, button) {

        if (!confirm('Are you sure you want to cancel this booking?')) {

            return;
        }

        button.disabled = true;

        try {

            await request(`${endpoint}/${id}/cancel`, 'PATCH');

            showSuccess('Booking cancelled successfully!');

            await loadBookings(currentPage);

        } catch (error) {

            alert(error.message);

        } finally {

            button.disabled = false;
        }
    }


    // Pagination

    function displayPagination(data) {

        document.getElementById('paginationInfo').textContent =
            `Total bookings: ${data.total}`;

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

            button.onclick = () => loadBookings(page);

            links.appendChild(button);
        }
    }


    // Apply Filters

    filterForm.addEventListener('submit', function (event) {

        event.preventDefault();

        loadBookings(1);
    });


    // Reset Filters

    filterForm.addEventListener('reset', function () {

        setTimeout(() => loadBookings(1), 0);
    });


    // Initial Load

    loadBookings();

});