@extends('layouts.dashboard')

@section('title', 'Admin Dashboard')

@section('content')

<div class="nx-admin-dashboard">

    {{-- Page Header --}}
    <div class="nx-page-header">
        <div>
            <h1>Welcome to Hussein Kids Hub!</h1>
<p>Manage visits, monitor bookings, and create joyful experiences.</p>
        </div>
    </div>

    {{-- Date Filter --}}
    @php
        $periodOptions = [
            'today' => 'Today',
            '7' => 'Last 7 Days',
            '14' => 'Last 14 Days',
            '30' => 'Last 30 Days',
            'month' => 'This Month',
            'all' => 'All Time',
        ];
    @endphp

    <form method="GET" action="{{ route('admin.dashboard') }}" class="museum-dashboard-filter">
        <label for="period">Date Range</label>
        <select name="period" id="period" >
            @foreach ($periodOptions as $value => $label)
                <option value="{{ $value }}" @selected((string) $value === '14')>{{ $label }}</option>
            @endforeach
        </select>
        <noscript><button type="submit">Apply</button></noscript>
    </form>

    <p id="dashboardError" role="alert" hidden></p>

    {{-- Statistics Cards --}}
    @php
        $cards = [
            ['Registered Visitors', 'totalVisitors', 'users', '#2B9668', '#E0F2E9'],
            ['Total Bookings', 'totalBookings', 'calendar', '#F04432', '#FFEBE7'],
            ['Total Revenue', 'totalRevenue', 'credit-card', '#986F00', '#FFF4CE'],
            ['Waiting Visitors', 'waitingVisitors', 'clock', '#2B9668', '#E0F2E9'],
            ['Staff Requests', 'pendingStaff', 'user', '#F04432', '#FFEBE7'],
            ['Pending Reviews', 'pendingReviews', 'star', '#986F00', '#FFF4CE'],
        ];
    @endphp

    <div class="museum-kpi-grid">

        @foreach ($cards as [$label, $value, $icon, $color, $background])

            <div class="museum-kpi-card">

                <div class="museum-kpi-icon"
                     style="color: {{ $color }};
                            background: {{ $background }};">

                    @include('layouts.dashboard.partials.icon', [
                        'name' => $icon,
                        'size' => 24
                    ])

                </div>

                <div class="museum-kpi-info">

                    <div class="museum-kpi-label">
                        {{ $label }}
                    </div>

                    <div class="museum-kpi-value" id="{{ $value }}">
                        —
                    </div>

                </div>

            </div>

        @endforeach

    </div>

    {{-- Charts --}}
    <div class="museum-charts-grid">
        <div class="museum-panel">
            <div class="museum-panel-header"><h2>Revenue Overview</h2><p>Daily paid revenue · <span id="periodLabel">—</span></p></div>
            <div class="museum-chart-container"><canvas id="revenueChart"></canvas></div>
        </div>
        <div class="museum-panel">
            <div class="museum-panel-header"><h2>Completion Rate</h2><p>Completed bookings / Total bookings</p></div>
            <div class="museum-ring"><canvas id="statusChart"></canvas><div class="museum-ring-label"><strong id="completionRate">—</strong><span id="completionText">—</span></div></div>
        </div>
        <div class="museum-panel">
            <div class="museum-panel-header"><h2>Bookings Overview</h2><p>Number of bookings by status</p></div>
            <div class="museum-chart-container"><canvas id="bookingsChart"></canvas></div>
        </div>
        <div class="museum-panel">
            <div class="museum-panel-header"><h2>Booking Distribution</h2><p>Share of bookings in selected period</p></div>
            @foreach (['confirmed', 'waiting', 'inside', 'completed', 'cancelled', 'absent'] as $distributionStatus)
<div class="museum-progress-row" data-status="{{ $distributionStatus }}">
                    <div class="museum-progress-label"><span>{{ ucfirst($distributionStatus) }}</span><strong>—</strong></div>
                    <div class="museum-progress-track" role="progressbar" aria-label="{{ ucfirst($distributionStatus) }}" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100"><div style="width: 0%"></div></div>
                </div>
            @endforeach
        </div>
    </div>

    {{-- Recent Bookings --}}
    <div class="museum-panel museum-bookings-panel" id="recent-bookings">
        <div class="museum-panel-header museum-bookings-heading">
            <div>
                <h2>Recent Bookings</h2>
                <p>Reservations in selected period</p>
            </div>
            <span class="museum-result-count">—</span>
        </div>
        <form method="GET" action="{{ route('admin.dashboard') }}#recent-bookings" class="museum-bookings-filter">
            
            <div class="museum-filter-field museum-search-field">
                <label for="booking-search">Search</label>
                <input type="search" id="booking-search" name="search" value="" placeholder="Visitor name or booking number">
            </div>
            <div class="museum-filter-field">
                <label for="booking-status">Status</label>
                <select id="booking-status" name="status">
                    <option value="all" selected>All Statuses</option>
                    @foreach (['confirmed', 'waiting', 'inside', 'completed', 'cancelled', 'absent'] as $option)
                        <option value="{{ $option }}" >{{ ucfirst($option) }}</option>
                    @endforeach
                </select>
            </div>
            <div class="museum-filter-field">
                <label for="booking-sort">Sort By</label>
                <select id="booking-sort" name="sort">
                    <option value="desc" selected>Newest First</option>
                    <option value="asc" >Oldest First</option>
                </select>
            </div>
            <button type="submit" class="museum-filter-apply">Apply</button>
            <a class="museum-filter-reset" href="#recent-bookings">Reset</a>
        </form>
        <div class="museum-table-wrapper">
            <table class="museum-table">
                <thead>
                    <tr>
                        <th>Booking Number</th>
                        <th>Visitor</th>
                        <th>Guests</th>
                        <th>Total Price</th>
                        <th>Status</th>
                        <th>Booking Date</th>
                        <th>Visit Date</th>
                    </tr>
                </thead>
                <tbody id="bookingRows"><tr><td colspan="7" class="museum-empty">Loading...</td></tr></tbody>
            </table>
        </div>
        {{-- Pagination --}}
        <div class="museum-pagination">
            <div class="museum-pagination-info" id="paginationInfo"></div>
            <nav class="museum-pagination-links" id="paginationLinks" aria-label="Bookings pagination"></nav>
        </div>
    </div>

</div>

@endsection

@push('styles')

<style>

    .museum-dashboard-filter {
        display: flex;
        align-items: center;
        justify-content: flex-end;
        flex-wrap: wrap;
        gap: 12px;
        margin: 0;
    }
    .museum-dashboard-filter label {
        font-size: 13px;
        font-weight: 600;
        color: var(--nx-text-secondary);
    }
    .museum-dashboard-filter select {
        padding: 10px 14px;
        min-width: 170px;
        border: 1px solid var(--nx-border);
        border-radius: 8px;
        background: var(--nx-card);
        color: var(--nx-text);
        font-family: inherit;
        font-size: 13px;
        cursor: pointer;
    }
    .museum-dashboard-filter select:focus {
        outline: 2px solid var(--nx-primary);
        outline-offset: 2px;
    }


    .nx-admin-dashboard {
        display: flex;
        flex-direction: column;
        gap: 24px;
        width: 100%;
        min-width: 0;
    }

    .nx-admin-dashboard .nx-page-header { background: var(--nx-accent-soft); padding: 24px; border-radius: 16px; }
    .museum-ring { position: relative; height: 250px; max-width: 250px; margin: auto; }
    .museum-ring-label { position: absolute; inset: 0; display: flex; flex-direction: column; align-items: center; justify-content: center; pointer-events: none; }
    .museum-ring-label strong { font-size: 32px; color: var(--nx-text); }
    .museum-ring-label span { font-size: 12px; color: var(--nx-text-muted); }
    .museum-progress-row { margin-bottom: 16px; }
    .museum-progress-label { display: flex; justify-content: space-between; gap: 8px; font-size: 13px; margin-bottom: 7px; }
    .museum-progress-track { height: 9px; background: var(--nx-chart-track); border-radius: 999px; overflow: hidden; }
    .museum-progress-track > div { height: 100%; background: var(--nx-primary); border-radius: inherit; }

    /* Statistics Grid */

    .museum-kpi-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 20px;
        width: 100%;
    }

    .museum-kpi-card {
        display: flex;
        align-items: center;
        gap: 16px;
        min-width: 0;
        padding: 24px;
        background: var(--nx-card);
        border: 1px solid var(--nx-border);
        border-radius: 16px;
        box-shadow: var(--nx-shadow-1);
        transition: transform .2s ease, box-shadow .2s ease;
    }

    .museum-kpi-card:hover {
        transform: translateY(-3px);
        box-shadow: var(--nx-shadow-2);
    }

    .museum-kpi-icon {
        width: 52px;
        height: 52px;
        flex-shrink: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 14px;
    }

    .museum-kpi-info {
        min-width: 0;
    }

    .museum-kpi-label {
        color: var(--nx-text-secondary);
        font-size: 13px;
        font-weight: 500;
    }

    .museum-kpi-value {
        color: var(--nx-text);
        font-size: 26px;
        font-weight: 800;
        margin-top: 6px;
        overflow-wrap: anywhere;
    }

    /* Charts Grid */

    .museum-charts-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 20px;
        width: 100%;
    }

    .museum-panel {
        background: var(--nx-card);
        border: 1px solid var(--nx-border);
        border-radius: 16px;
        padding: 24px;
        min-width: 0;
        box-shadow: var(--nx-shadow-1);
    }

    .museum-panel-header {
        margin-bottom: 24px;
    }

    .museum-panel-header h2 {
        font-size: 19px;
        font-weight: 700;
        color: var(--nx-text);
    }

    .museum-panel-header p {
        font-size: 13px;
        color: var(--nx-text-muted);
        margin-top: 5px;
    }

    .museum-chart-container {
        position: relative;
        width: 100%;
        height: 290px;
    }

    .museum-chart-empty {
        position: absolute;
        inset: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        color: var(--nx-text-muted);
        font-size: 14px;
        pointer-events: none;
    }

    /* Table */

    .museum-table-wrapper {
        display: block;
        width: 100%;
        max-width: 100%;
        min-width: 0;
        overflow-x: auto;
    }

    .museum-table-wrapper .museum-table {
        display: table;
        width: 100%;
        min-width: 700px;
        max-width: none;
        border-collapse: collapse;
        table-layout: auto;
    }

    .museum-table thead { display: table-header-group; }
    .museum-table tbody { display: table-row-group; }
    .museum-table tr { display: table-row; }

    .museum-table th,
    .museum-table td {
        display: table-cell;
        text-align: left;
        vertical-align: middle;
        white-space: nowrap;
        padding: 16px 15px;
    }

    .museum-table th {
        background: var(--nx-surface);
        color: var(--nx-text-secondary);
        font-size: 13px;
        font-weight: 600;
    }

    .museum-table td {
        font-size: 14px;
        border-bottom: 1px solid var(--nx-divider);
    }

    .museum-table .museum-empty {
        text-align: center;
        padding: 35px;
        color: var(--nx-text-muted);
    }

    /* Booking Status */

    .museum-status {
        display: inline-flex;
        align-items: center;
        padding: 5px 12px;
        border-radius: 999px;
        font-size: 12px;
        font-weight: 600;
        background: #F3F4F6;
        color: #4B5563;
    }

    .museum-status--confirmed {
        background: #E0F2E9;
        color: #17613F;
    }

    .museum-status--waiting {
        background: #FFF4CE;
        color: #856000;
    }

    .museum-status--inside {
        background: #FFEBE7;
        color: #A52D20;
    }

    .museum-status--completed {
        background: #EAF6EF;
        color: #145C3A;
    }

    .museum-status--cancelled {
        background: #FDEDEC;
        color: #912018;
    }

    .museum-status--absent {
        background: #F3F4F6;
        color: #4B5563;
    }

    /* Responsive */

    @media (max-width: 1100px) {

        .museum-kpi-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .museum-charts-grid {
            grid-template-columns: 1fr;
        }

    }

    @media (max-width: 576px) {

        .museum-kpi-grid {
            grid-template-columns: 1fr;
        }

        .museum-kpi-card,
        .museum-panel {
            padding: 16px;
        }

        .museum-chart-container {
            height: 250px;
        }

    }


    /* Recent Bookings Filters */
    .museum-bookings-heading { display:flex; align-items:center; justify-content:space-between; gap:12px; flex-wrap:wrap; margin-bottom:16px; }
    .museum-result-count { color:var(--nx-primary-hover); font-size:13px; font-weight:600; }
    .museum-bookings-filter { display:flex; flex-wrap:wrap; align-items:flex-end; gap:10px; margin-bottom:20px; }
    .museum-filter-field { display:flex; flex-direction:column; gap:6px; min-width:130px; }
    .museum-search-field { flex:1; min-width:210px; }
    .museum-filter-field label { font-size:12px; font-weight:600; color:var(--nx-text-secondary); }
    .museum-filter-field input, .museum-filter-field select { width:100%; min-width:0; height:40px; box-sizing:border-box; padding:0 12px; border:1px solid var(--nx-border); border-radius:8px; background:var(--nx-card); color:var(--nx-text); font:inherit; font-size:13px; }
    .museum-filter-field input:focus, .museum-filter-field select:focus { outline:2px solid var(--nx-primary); outline-offset:2px; }
    .museum-filter-apply, .museum-filter-reset { display:inline-flex; align-items:center; justify-content:center; height:40px; box-sizing:border-box; padding:0 16px; border-radius:8px; font:inherit; font-size:13px; font-weight:600; text-decoration:none; cursor:pointer; }
    .museum-filter-apply { background:var(--nx-primary-hover); color:white; border:1px solid var(--nx-primary-hover); }
    .museum-filter-reset { background:var(--nx-card); color:var(--nx-text-secondary); border:1px solid var(--nx-border); }
    .museum-bookings-panel .museum-table-wrapper { border:1px solid var(--nx-border); border-radius:10px; }
    .museum-bookings-panel .museum-table th, .museum-bookings-panel .museum-table td { padding:12px; font-size:13px; }
    .museum-bookings-panel .museum-table tbody tr:hover { background:var(--nx-info-bg); }
    .museum-bookings-panel .museum-table tbody tr:last-child td { border-bottom:0; }
    .museum-booking-id { color:var(--nx-primary-hover); font-weight:600; }
    .museum-visitor-name { font-weight:600; }
    .museum-visit-time { display:block; margin-top:4px; color:var(--nx-text-muted); font-size:11px; }
    @media (max-width:576px) { .museum-filter-field { flex:1 1 100%; min-width:0; } }

    /* Pagination */
    .museum-pagination { display:flex; align-items:center; justify-content:space-between; flex-wrap:wrap; gap:16px; padding-top:18px; }
    .museum-pagination-info { font-size:13px; color:var(--nx-text-muted); }
    .museum-pagination-links { display:flex; align-items:center; flex-wrap:wrap; gap:6px; }
    .museum-pagination-links a, .museum-pagination-links span { display:inline-flex; align-items:center; justify-content:center; min-width:36px; height:36px; box-sizing:border-box; padding:0 10px; border:1px solid var(--nx-border); border-radius:8px; background:var(--nx-card); color:var(--nx-text); font-size:13px; font-weight:600; text-decoration:none; }
    .museum-pagination-links a:hover { background:var(--nx-success-bg); border-color:var(--nx-primary); color:var(--nx-primary-hover); }
    .museum-pagination-links a:focus-visible { outline:2px solid var(--nx-primary); outline-offset:2px; }
    .museum-pagination-links .museum-page-active { background:var(--nx-primary-hover); border-color:var(--nx-primary-hover); color:#fff; }
    .museum-pagination-links .museum-page-disabled { opacity:.4; cursor:not-allowed; }
    @media (max-width:576px) { .museum-pagination { justify-content:center; } }

</style>

@endpush

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const byId = id => document.getElementById(id);
    const keys = ['confirmed', 'waiting', 'inside', 'completed', 'cancelled', 'absent'];
    const capitalize = value => value.charAt(0).toUpperCase() + value.slice(1);
    const money = value => Number(value ?? 0).toFixed(3) + ' JOD';
    const charts = [];
    let requestNumber = 0;

    function renderCharts(data) {
        if (!window.Chart) { console.error('Chart.js is not loaded.'); return; }
        charts.forEach(chart => chart.destroy());
        charts.length = 0;
        const Chart = window.Chart;
        const css = getComputedStyle(document.documentElement);
        const token = name => css.getPropertyValue(name).trim();
        const green = token('--nx-primary');
        const track = token('--nx-chart-track');
        const statuses = data.bookingStatuses;
        const keys = ['confirmed','waiting','inside','completed','cancelled','absent'];
        const labels = keys.map(s => s.charAt(0).toUpperCase() + s.slice(1));
        const values = keys.map(s => Number(statuses[s] ?? 0));
        const rate = Number(data.completionRate);
        Chart.defaults.font.family = 'Inter, sans-serif';
        Chart.defaults.color = token('--nx-text-muted');
        const options = (money = false) => ({
            responsive: true, maintainAspectRatio: false,
            plugins: { legend: { display: false } },
            scales: {
                x: { grid: { display: false }, ticks: { maxRotation: 0, autoSkip: true } },
                y: { beginAtZero: true, grid: { color: token('--nx-chart-grid') }, ticks: money ? { callback: v => v + ' JOD' } : { precision: 0 } }
            }
        });
        const canvas = document.getElementById('revenueChart');
        const gradient = canvas.getContext('2d').createLinearGradient(0, 0, 0, 290);
        gradient.addColorStop(0, 'rgba(43,150,104,.30)');
        gradient.addColorStop(1, 'rgba(43,150,104,.02)');
        charts.push(new Chart(canvas, {
            type: 'line',
            data: { labels: data.revenueLabels, datasets: [{ label: 'Revenue (JOD)', data: data.revenueValues, borderColor: green, backgroundColor: gradient, fill: true, tension: .35, cubicInterpolationMode: 'monotone', borderWidth: 2, pointRadius: 2, pointHoverRadius: 5 }] },
            options: options(true)
        }));
        charts.push(new Chart(document.getElementById('bookingsChart'), {
            type: 'bar', data: { labels, datasets: [{ label: 'Bookings', data: values, backgroundColor: green, borderRadius: 7, maxBarThickness: 36 }] }, options: options()
        }));
        charts.push(new Chart(document.getElementById('statusChart'), {
            type: 'doughnut', data: { labels: ['Completed', 'Other'], datasets: [{ data: [rate, 100-rate], backgroundColor: [green, track], borderWidth: 0, borderRadius: 5 }] },
            options: { responsive: true, maintainAspectRatio: false, cutout: '82%', plugins: { legend: { display: false }, tooltip: { enabled: false } } }
        }));
    }

    function renderBookings(bookings) {
        const body = byId('bookingRows');
        body.replaceChildren();
        function cell(row, value, className = '') {
            const td = row.insertCell();
            td.className = className;
            td.textContent = value ?? 'N/A';
            return td;
        }
        function dateText(value, time = false) {
            if (!value) return 'N/A';
            const date = new Date(value.replace(' ', 'T'));
            if (Number.isNaN(date.getTime())) return 'N/A';
            return time ? date.toLocaleTimeString('en-GB', {hour:'2-digit', minute:'2-digit', hour12:true}) : date.toLocaleDateString('en-GB', {day:'2-digit', month:'short', year:'numeric'});
        }
        bookings.data.forEach(booking => {
            const row = body.insertRow();
            const number = String(booking.booking_number ?? '');
            cell(row, number.length > 13 ? number.slice(0, 10) + '...' : number, 'museum-booking-id').title = number;
            cell(row, booking.user?.name ?? 'Unknown', 'museum-visitor-name');
            cell(row, booking.visitor_count);
            cell(row, money(booking.total_price));
            const status = String(booking.status ?? '');
            const badge = document.createElement('span');
            badge.className = 'museum-status' + (keys.includes(status) ? ' museum-status--' + status : '');
            badge.textContent = capitalize(status);
            cell(row, '').append(badge);
            cell(row, dateText(booking.created_at));
            const visit = booking.time_slot?.start_at;
            const td = cell(row, dateText(visit));
            if (visit) {
                const small = document.createElement('small');
                small.className = 'museum-visit-time';
                small.textContent = dateText(visit, true);
                td.append(small);
            }
        });
        if (!bookings.data.length) {
            const td = cell(body.insertRow(), 'No bookings match your filters.', 'museum-empty');
            td.colSpan = 7;
        }
        document.querySelector('.museum-result-count').textContent = bookings.total + ' bookings';
        byId('paginationInfo').textContent = bookings.from ? `Showing ${bookings.from}–${bookings.to} of ${bookings.total} bookings` : 'No bookings on this page.';
        const nav = byId('paginationLinks');
        nav.replaceChildren();
        if (bookings.last_page <= 1) return;
        function link(label, page, active = false, disabled = false) {
            const el = document.createElement(active || disabled ? 'span' : 'a');
            el.textContent = label;
            if (active) { el.className = 'museum-page-active'; el.setAttribute('aria-current', 'page'); }
            else if (disabled) { el.className = 'museum-page-disabled'; el.setAttribute('aria-disabled', 'true'); }
            else { el.href = '#recent-bookings'; el.addEventListener('click', event => { event.preventDefault(); loadDashboard(page); }); }
            nav.append(el);
        }
        link('‹', bookings.current_page - 1, false, bookings.current_page === 1);
        for (let page = Math.max(1, bookings.current_page - 2); page <= Math.min(bookings.last_page, bookings.current_page + 2); page++) link(page, page, page === bookings.current_page);
        link('›', bookings.current_page + 1, false, bookings.current_page >= bookings.last_page);
    }

    async function loadDashboard(page = 1) {
        const request = ++requestNumber;
        const error = byId('dashboardError');
        error.hidden = true;
        const params = new URLSearchParams({period: byId('period').value, search: byId('booking-search').value, status: byId('booking-status').value, sort: byId('booking-sort').value, page});
        try {
            const response = await fetch('/api/admin/dashboard?' + params, {headers: {'Accept': 'application/json'}, credentials: 'same-origin'});
            if (!response.ok) throw new Error('Unable to load dashboard (HTTP ' + response.status + ').');
            const data = await response.json();
            if (request !== requestNumber) return;
            ['totalVisitors','totalBookings','waitingVisitors','pendingStaff','pendingReviews'].forEach(key => byId(key).textContent = data[key]);
            byId('totalRevenue').textContent = money(data.totalRevenue);
            byId('periodLabel').textContent = byId('period').selectedOptions[0].textContent;
            byId('completionRate').textContent = data.completionRate + '%';
            byId('completionText').textContent = `${data.completedBookings} of ${data.totalBookings} bookings`;
            document.querySelectorAll('[data-status]').forEach(row => {
                const count = Number(data.bookingStatuses[row.dataset.status] ?? 0);
                const percent = data.totalBookings ? Math.round(count / data.totalBookings * 1000) / 10 : 0;
                row.querySelector('strong').textContent = `${count} · ${percent}%`;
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
    document.querySelector('.museum-dashboard-filter').addEventListener('submit', event => { event.preventDefault(); loadDashboard(); });
    byId('period').addEventListener('change', () => loadDashboard());
    document.querySelector('.museum-bookings-filter').addEventListener('submit', event => { event.preventDefault(); loadDashboard(); });
    document.querySelector('.museum-filter-reset').addEventListener('click', event => {
        event.preventDefault();
        byId('booking-search').value = '';
        byId('booking-status').value = 'all';
        byId('booking-sort').value = 'desc';
        loadDashboard();
    });
    loadDashboard();
});
</script>
@endpush
