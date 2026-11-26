@extends('layouts.dashboard')

@section('title', 'Manage Time Slots')

@section('content')

<meta name="csrf-token" content="{{ csrf_token() }}">

<div class="slots-page">

    <div class="nx-page-header">
        <h1>Manage Time Slots</h1>
        <p>Manage museum visiting times and capacity.</p>
    </div>

    <div id="slotsPanel"
         data-url="{{ url('/api/admin/time-slots') }}">

        <!-- Add and Edit Form -->

        <div class="slots-panel">

            <h3 id="formTitle">Add Time Slot</h3>

            <form id="slotForm" class="slots-form">

                <div class="slot-field">
                    <label for="date">Date</label>
                    <input type="date" id="date" required>
                </div>

                <div class="slot-field">
                    <label for="startTime">Start Time</label>
                    <input type="time" id="startTime" required>
                </div>

                <div class="slot-field">
                    <label for="endTime">End Time</label>
                    <input type="time" id="endTime" required>
                </div>

                <div class="slot-field">
                    <label for="capacity">Capacity</label>
                    <input type="number" id="capacity" min="1" required>
                </div>

                <div class="slot-field">
                    <label for="status">Status</label>

                    <select id="status">
                        <option value="available">Available</option>
                        <option value="closed">Closed</option>
                    </select>
                </div>

                <div class="slot-form-actions">

                    <button type="submit" class="apply-btn" id="saveBtn">
                        Add Time Slot
                    </button>

                    <button type="button" class="reset-btn" id="cancelBtn" hidden>
                        Cancel
                    </button>

                </div>

            </form>

        </div>


        <!-- Time Slots List -->

        <div class="slots-panel">

            <h3>All Time Slots</h3>

            <form id="filterForm" class="slots-filters">

                <div class="slot-field">
                    <label for="filterDate">Date</label>
                    <input type="date" id="filterDate">
                </div>

                <div class="slot-field">
                    <label for="filterStatus">Status</label>

                    <select id="filterStatus">
                        <option value="">All Statuses</option>
                        <option value="available">Available</option>
                        <option value="closed">Closed</option>
                    </select>
                </div>

                <div class="slot-field">
                    <label for="sortDirection">Sort By</label>

                    <select id="sortDirection">
                        <option value="desc">Newest First</option>
                        <option value="asc">Oldest First</option>
                    </select>
                </div>

                <div class="slot-form-actions">
                    <button type="submit" class="apply-btn">Filter</button>
                    <button type="reset" class="reset-btn">Reset</button>
                </div>

            </form>


            <!-- Table -->

            <div class="slots-table-wrapper">

                <table class="slots-table">

                    <thead>
                        <tr>
                            <th>Date</th>
                            <th>Start Time</th>
                            <th>End Time</th>
                            <th>Capacity</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>

                    <tbody id="slotsTable">
                        <tr>
                            <td colspan="6">Loading...</td>
                        </tr>
                    </tbody>

                </table>

            </div>


            <!-- Pagination -->

            <div class="slots-pagination">

                <span id="paginationInfo"></span>

                <div id="paginationLinks"></div>

            </div>

        </div>

    </div>

</div>

@endsection

@push('styles')
<link rel="stylesheet" href="{{ asset('css/admin/time-slots.css') }}">
@endpush

@push('scripts')
<script src="{{ asset('js/admin/time-slots.js') }}" defer></script>
@endpush