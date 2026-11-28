document.addEventListener('DOMContentLoaded', function () {

    const byId = id => document.getElementById(id);

    const keys = ['confirmed', 'waiting', 'inside', 'completed', 'cancelled', 'absent'];

    const capitalize = value => value.charAt(0).toUpperCase() + value.slice(1);

    const money = value => Number(value ?? 0).toFixed(3) + ' JOD';

    const charts = [];

    let requestNumber = 0;


    // Render Charts

    function renderCharts(data) {

        if (!window.Chart) {
            console.error('Chart.js is not loaded.');
            return;
        }

        charts.forEach(chart => chart.destroy());

        charts.length = 0;

        const Chart = window.Chart;

        const css = getComputedStyle(document.documentElement);

        const token = name => css.getPropertyValue(name).trim();

        const green = token('--nx-primary');

        const track = token('--nx-chart-track');

        const statuses = data.bookingStatuses;

        const keys = ['confirmed', 'waiting', 'inside', 'completed', 'cancelled', 'absent'];

        const labels = keys.map(s => s.charAt(0).toUpperCase() + s.slice(1));

        const values = keys.map(s => Number(statuses[s] ?? 0));

        const rate = Number(data.completionRate);

        Chart.defaults.font.family = 'Inter, sans-serif';

        Chart.defaults.color = token('--nx-text-muted');

        const options = (money = false) => ({
            responsive: true,
            maintainAspectRatio: false,

            plugins: {
                legend: {
                    display: false
                }
            },

            scales: {
                x: {
                    grid: {
                        display: false
                    },
                    ticks: {
                        maxRotation: 0,
                        autoSkip: true
                    }
                },

                y: {
                    beginAtZero: true,
                    grid: {
                        color: token('--nx-chart-grid')
                    },
                    ticks: money
                        ? { callback: v => v + ' JOD' }
                        : { precision: 0 }
                }
            }
        });


        // Revenue Chart

        const canvas = document.getElementById('revenueChart');

        const gradient = canvas.getContext('2d')
            .createLinearGradient(0, 0, 0, 290);

        gradient.addColorStop(0, 'rgba(43,150,104,.30)');

        gradient.addColorStop(1, 'rgba(43,150,104,.02)');

        charts.push(new Chart(canvas, {
            type: 'line',

            data: {
                labels: data.revenueLabels,

                datasets: [{
                    label: 'Revenue (JOD)',
                    data: data.revenueValues,
                    borderColor: green,
                    backgroundColor: gradient,
                    fill: true,
                    tension: .35,
                    cubicInterpolationMode: 'monotone',
                    borderWidth: 2,
                    pointRadius: 2,
                    pointHoverRadius: 5
                }]
            },

            options: options(true)
        }));


        // Bookings Chart

        charts.push(new Chart(
            document.getElementById('bookingsChart'), {

            type: 'bar',

            data: {
                labels,

                datasets: [{
                    label: 'Bookings',
                    data: values,
                    backgroundColor: green,
                    borderRadius: 7,
                    maxBarThickness: 36
                }]
            },

            options: options()
        }));


        // Completion Rate Chart

        charts.push(new Chart(
            document.getElementById('statusChart'), {

            type: 'doughnut',

            data: {
                labels: ['Completed', 'Other'],

                datasets: [{
                    data: [rate, 100 - rate],
                    backgroundColor: [green, track],
                    borderWidth: 0,
                    borderRadius: 5
                }]
            },

            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: '82%',

                plugins: {
                    legend: {
                        display: false
                    },

                    tooltip: {
                        enabled: false
                    }
                }
            }
        }));
    }


    // Render Bookings

    function renderBookings(bookings) {

        const body = byId('bookingRows');

        body.replaceChildren();


        // Add Table Cell

        function cell(row, value, className = '') {

            const td = row.insertCell();

            td.className = className;

            td.textContent = value ?? 'N/A';

            return td;
        }


        // Format Date and Time

        function dateText(value, time = false) {

            if (!value) return 'N/A';

            const date = new Date(value.replace(' ', 'T'));

            if (Number.isNaN(date.getTime())) return 'N/A';

            return time
                ? date.toLocaleTimeString('en-GB', {
                    hour: '2-digit',
                    minute: '2-digit',
                    hour12: true
                })
                : date.toLocaleDateString('en-GB', {
                    day: '2-digit',
                    month: 'short',
                    year: 'numeric'
                });
        }


        // Display Bookings

        bookings.data.forEach(booking => {

            const row = body.insertRow();

            const number = String(booking.booking_number ?? '');

            cell(
                row,
                number.length > 13
                    ? number.slice(0, 10) + '...'
                    : number,
                'museum-booking-id'
            ).title = number;

            cell(
                row,
                booking.user?.name ?? 'Unknown',
                'museum-visitor-name'
            );

            cell(row, booking.visitor_count);

            cell(row, money(booking.total_price));


            // Booking Status

            const status = String(booking.status ?? '');

            const badge = document.createElement('span');

            badge.className = 'museum-status' +
                (keys.includes(status)
                    ? ' museum-status--' + status
                    : '');

            badge.textContent = capitalize(status);

            cell(row, '').append(badge);


            // Booking Date

            cell(row, dateText(booking.created_at));


            // Visit Date and Time

            const visit = booking.time_slot?.start_at;

            const td = cell(row, dateText(visit));

            if (visit) {

                const small = document.createElement('small');

                small.className = 'museum-visit-time';

                small.textContent = dateText(visit, true);

                td.append(small);
            }
        });


        // Empty Bookings

        if (!bookings.data.length) {

            const td = cell(
                body.insertRow(),
                'No bookings match your filters.',
                'museum-empty'
            );

            td.colSpan = 7;
        }


        // Pagination

        document.querySelector('.museum-result-count').textContent =
            bookings.total + ' bookings';

        byId('paginationInfo').textContent = bookings.from
            ? `Showing ${bookings.from}–${bookings.to} of ${bookings.total} bookings`
            : 'No bookings on this page.';

        const nav = byId('paginationLinks');

        nav.replaceChildren();

        if (bookings.last_page <= 1) return;


        function link(label, page, active = false, disabled = false) {

            const el = document.createElement(
                active || disabled ? 'span' : 'a'
            );

            el.textContent = label;

            if (active) {

                el.className = 'museum-page-active';

                el.setAttribute('aria-current', 'page');

            } else if (disabled) {

                el.className = 'museum-page-disabled';

                el.setAttribute('aria-disabled', 'true');

            } else {

                el.href = '#recent-bookings';

                el.addEventListener('click', event => {

                    event.preventDefault();

                    loadDashboard(page);
                });
            }

            nav.append(el);
        }


        // Previous Page

        link(
            '‹',
            bookings.current_page - 1,
            false,
            bookings.current_page === 1
        );


        // Page Numbers

        for (
            let page = Math.max(1, bookings.current_page - 2);
            page <= Math.min(bookings.last_page, bookings.current_page + 2);
            page++
        ) {
            link(page, page, page === bookings.current_page);
        }


        // Next Page

        link(
            '›',
            bookings.current_page + 1,
            false,
            bookings.current_page >= bookings.last_page
        );
    }


    // Load Dashboard

    async function loadDashboard(page = 1) {

        const request = ++requestNumber;

        const error = byId('dashboardError');

        error.hidden = true;

        const params = new URLSearchParams({

            period: byId('period').value,

            search: byId('booking-search').value,

            status: byId('booking-status').value,

            sort: byId('booking-sort').value,

            page
        });

        try {

            const response = await fetch(
                '/api/admin/dashboard?' + params, {

                headers: {
                    'Accept': 'application/json'
                },

                credentials: 'same-origin'
            });

            if (!response.ok) {

                throw new Error(
                    'Unable to load dashboard (HTTP ' +
                    response.status + ').'
                );
            }

            const data = await response.json();

            if (request !== requestNumber) return;


            // Statistics Cards

            [
                'totalVisitors',
                'totalBookings',
                'waitingVisitors',
                'pendingStaff',
                'pendingReviews'
            ].forEach(key => byId(key).textContent = data[key]);

            byId('totalRevenue').textContent =
                money(data.totalRevenue);

            byId('periodLabel').textContent =
                byId('period').selectedOptions[0].textContent;

            byId('completionRate').textContent =
                data.completionRate + '%';

            byId('completionText').textContent =
                `${data.completedBookings} of ${data.totalBookings} bookings`;


            // Booking Distribution

            document.querySelectorAll('[data-status]').forEach(row => {

                const count = Number(
                    data.bookingStatuses[row.dataset.status] ?? 0
                );

                const percent = data.totalBookings
                    ? Math.round(count / data.totalBookings * 1000) / 10
                    : 0;

                row.querySelector('strong').textContent =
                    `${count} · ${percent}%`;

                const track = row.querySelector('.museum-progress-track');

                track.setAttribute('aria-valuenow', percent);

                track.firstElementChild.style.width = percent + '%';
            });


            renderBookings(data.recentBookings);

            renderCharts(data);

        } catch (err) {

            if (request !== requestNumber) return;

            error.textContent = err.message;

            error.hidden = false;

            console.error(err);
        }
    }


    // Dashboard Date Filter

    document.querySelector('.museum-dashboard-filter')
        .addEventListener('submit', event => {

            event.preventDefault();

            loadDashboard();
        });

    byId('period').addEventListener('change', () => loadDashboard());


    // Bookings Filters

    document.querySelector('.museum-bookings-filter')
        .addEventListener('submit', event => {

            event.preventDefault();

            loadDashboard();
        });


    // Reset Filters

    document.querySelector('.museum-filter-reset')
        .addEventListener('click', event => {

            event.preventDefault();

            byId('booking-search').value = '';

            byId('booking-status').value = 'all';

            byId('booking-sort').value = 'desc';

            loadDashboard();
        });


    // Initial Load

    loadDashboard();

});