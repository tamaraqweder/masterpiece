@extends('layouts.dashboard')

@section('title', 'Manage Bookings')

@section('content')

<meta name="csrf-token" content="{{ csrf_token() }}">

<div class="bookings-page">

    <div class="nx-page-header">
        <h1>Manage Bookings</h1>
        <p>View and manage museum visitor bookings.</p>
    </div>

    <div class="bookings-panel"
         id="bookingsPanel"
         data-url="{{ url('/api/admin/bookings') }}">

        <h3>All Bookings</h3>

        <!-- Filters -->

        <form id="filterForm" class="bookings-filters">

            <div class="booking-field">
                <label for="search">Search</label>
                <input type="text"
                       id="search"
                       placeholder="Booking number or visitor name">
            </div>

            <div class="booking-field">
                <label for="filterDate">Visit Date</label>
                <input type="date" id="filterDate">
            </div>

            <div class="booking-field">
                <label for="filterStatus">Status</label>

                <select id="filterStatus">
                    <option value="">All Statuses</option>
                    <option value="confirmed">Confirmed</option>
                    <option value="waiting">Waiting</option>
                    <option value="inside">Inside</option>
                    <option value="completed">Completed</option>
                    <option value="cancelled">Cancelled</option>
                    <option value="absent">Absent</option>
                </select>
            </div>

            <div class="booking-field">
                <label for="sortDirection">Sort By</label>

                <select id="sortDirection">
                    <option value="desc">Newest First</option>
                    <option value="asc">Oldest First</option>
                </select>
            </div>

            <div class="booking-filter-actions">
                <button type="submit" class="apply-btn">
                    Filter
                </button>

                <button type="reset" class="reset-btn">
                    Reset
                </button>
            </div>

        </form>


        <!-- Bookings Table -->

        <div class="bookings-table-wrapper">

            <table class="bookings-table">

                <thead>
                    <tr>
                        <th>Booking No.</th>
                        <th>Visitor</th>
                        <th>Date</th>
                        <th>Start Time</th>
                        <th>End Time</th>
                        <th>Visitors</th>
                        <th>Total Price</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody id="bookingsTable">
                    <tr>
                        <td colspan="9">Loading...</td>
                    </tr>
                </tbody>

            </table>

        </div>


        <!-- Pagination -->

        <div class="bookings-pagination">
            <span id="paginationInfo"></span>
            <div id="paginationLinks"></div>
        </div>

    </div>


    <!-- Booking Details Modal -->

    <dialog id="bookingModal" class="booking-modal">

        <div class="booking-modal-header">

            <h3>Booking Details</h3>

            <button type="button"
                    id="closeModal"
                    class="modal-close"
                    aria-label="Close">
                &times;
            </button>

        </div>

        <div id="bookingDetails" class="booking-details">
        </div>

        <div class="booking-modal-footer">

            <button type="button"
                    id="closeDetails"
                    class="reset-btn">
                Close
            </button>

        </div>

    </dialog>

</div>

@endsection

@push('styles')
<link rel="stylesheet" href="{{ asset('css/admin/bookings.css') }}">
@endpush

@push('scripts')
<script src="{{ asset('js/admin/bookings.js') }}" defer></script>
@endpush