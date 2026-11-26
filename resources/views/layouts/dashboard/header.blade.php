<header class="nx-topbar">

    <div class="nx-topbar__left">

        <button type="button"
                id="sidebarToggle"
                class="nx-btn nx-btn--ghost"
                aria-label="Toggle sidebar">

            <svg width="24" height="24"
                 viewBox="0 0 24 24"
                 fill="none"
                 stroke="currentColor"
                 stroke-width="2">

                <path d="M4 6h16M4 12h16M4 18h16"/>

            </svg>

        </button>

        <strong>Admin Dashboard</strong>

    </div>

    <div class="nx-topbar__right">

        <div class="nx-avatar">
            {{ strtoupper(substr(auth()->user()->name ?? 'Admin', 0, 1)) }}
        </div>

        <div>
            <strong>{{ auth()->user()->name ?? 'Admin' }}</strong>
            <small>Administrator</small>
        </div>

    </div>

</header>