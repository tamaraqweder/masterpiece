@php
    $links = [
        ['admin.dashboard', 'Dashboard', 'grid'],
        ['admin.users.index', 'Users', 'users'],
        ['admin.staff.index', 'Staff Requests', 'user'],
        ['admin.bookings.index', 'Bookings', 'calendar'],
        ['admin.ticket-types.index', 'Ticket Types', 'layers'],
        ['admin.time-slots.index', 'Time Slots', 'calendar'],
        ['admin.payments.index', 'Payments', 'credit-card'],
        ['admin.reviews.index', 'Reviews', 'star'],
        ['admin.rewards.index', 'Rewards', 'star'],
        ['admin.campaigns.index', 'AI Campaign Studio', 'cpu'],
    ];
@endphp

<aside class="nx-dashboard__sidebar">

   <div class="nx-sidebar__brand">
    <x-brand-logo />
</div>
    <nav class="nx-sidebar__nav">

        @foreach ($links as [$route, $label, $icon])

            <a href="{{ Route::has($route) ? route($route) : '#' }}"
               class="nx-sidebar__link {{ request()->routeIs($route) ? 'is-active' : '' }}">

                @include('layouts.dashboard.partials.icon', ['name' => $icon])

                <span>{{ $label }}</span>
            </a>

        @endforeach

    </nav>

    <div class="nx-sidebar__footer">

        @auth
            @if (Route::has('logout'))
                <form method="POST" action="{{ route('logout') }}">
                    @csrf

                    <button type="submit" class="nx-sidebar__link">
                        Logout
                    </button>
                </form>
            @endif
        @endauth

    </div>

</aside>