@extends('layouts.dashboard')

@section('title', 'Manage Users')

@section('content')

<meta name="csrf-token" content="{{ csrf_token() }}">

<div class="users-page">

    {{-- Page Header --}}

    <div class="nx-page-header">
        <h1>Manage Users</h1>
        <p>Manage visitors and staff accounts.</p>
    </div>


    <div class="users-panel"
         id="usersPanel"
         data-url="{{ url('/api/admin/users') }}">

        {{-- Search and Filters --}}

        <form id="filterForm" class="users-filters">

            {{-- Search --}}

            <div class="filter-field">

                <label for="search">Search</label>

                <input type="search"
                       id="search"
                       placeholder="Search by name">

            </div>


            {{-- Role Filter --}}

            <div class="filter-field">

                <label for="role">Role</label>

                <select id="role">
                    <option value="">All Roles</option>
                    <option value="visitor">Visitor</option>
                    <option value="staff">Staff</option>
                </select>

            </div>


            {{-- Status Filter --}}

            <div class="filter-field">

                <label for="status">Status</label>

                <select id="status">
                    <option value="">All Statuses</option>
                    <option value="active">Active</option>
                    <option value="pending">Pending</option>
                    <option value="rejected">Rejected</option>
                </select>

            </div>


            {{-- Sort By --}}

            <div class="filter-field">

                <label for="sortBy">Sort By</label>

                <select id="sortBy">
                    <option value="created_at">Created Date</option>
                    <option value="name">Name</option>
                </select>

            </div>


            {{-- Sort Direction --}}

            <div class="filter-field">

                <label for="sortDirection">Direction</label>

                <select id="sortDirection">
                    <option value="desc">Descending</option>
                    <option value="asc">Ascending</option>
                </select>

            </div>


            {{-- Filter Buttons --}}

            <button type="submit" class="apply-btn">
                Apply
            </button>

            <button type="reset" class="reset-btn">
                Reset
            </button>

        </form>


        {{-- Users Table --}}

        <div class="users-table-wrapper">

            <table class="users-table">

                <thead>

                    <tr>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Role</th>
                        <th>Status</th>
                        <th>Created At</th>
                        <th>Actions</th>
                    </tr>

                </thead>

                <tbody id="usersTable">

                    <tr>
                        <td colspan="7">Loading...</td>
                    </tr>

                </tbody>

            </table>

        </div>


        {{-- Pagination --}}

        <div class="users-pagination">

            <span id="paginationInfo" aria-live="polite"></span>

            <div id="paginationLinks"></div>

        </div>

    </div>

</div>

@endsection


{{-- CSS File --}}

@push('styles')

<link rel="stylesheet" href="{{ asset('css/admin/users.css') }}">

@endpush


{{-- JavaScript File --}}

@push('scripts')

<script src="{{ asset('js/admin/users.js') }}" defer></script>

@endpush