<style>
    .nx-dashboard {
        display: flex;
        min-height: 100vh;
    }

    .nx-dashboard__content {
        flex: 1;
        min-width: 0;
    }

    .nx-dashboard__sidebar {
        transition: width .2s ease, transform .2s ease;
    }

    .nx-topbar {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 12px 20px;
    }

    .nx-topbar__left,
    .nx-topbar__right {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .nx-topbar__right small {
        display: block;
        color: var(--nx-text-muted);
    }

    .nx-sidebar__brand {
        padding: 20px 16px;
        color: var(--nx-text);
    }

    .nx-sidebar__brand small {
        display: block;
        color: var(--nx-text-muted);
    }

    .nx-sidebar__nav {
        flex: 1;
        overflow-y: auto;
        padding: 12px;
        scrollbar-width: thin;
    }

    .nx-sidebar__link {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 12px;
        margin-bottom: 4px;
        border-radius: 8px;
        color: var(--nx-sidebar-text);
        text-decoration: none;
    }

    .nx-sidebar__link:hover {
        background: var(--nx-sidebar-hover);
        color: var(--nx-primary-hover);
    }

    .nx-sidebar__link.is-active {
        background: var(--nx-primary-hover);
        color: white;
    }

    .nx-sidebar__footer {
        padding: 12px;
    }

    .nx-sidebar__footer button {
        background: transparent;
        border: 0;
        cursor: pointer;
        width: 100%;
    }

    /* Desktop Sidebar */

    @media (min-width: 769px) {

        .nx-dashboard.is-nav-collapsed
        .nx-dashboard__sidebar {
            display: none;
        }

        .nx-dashboard.is-nav-collapsed
        .nx-dashboard__content {
            flex: 1;
            width: 100%;
            min-width: 0;
            margin-inline-start: 0;
        }
    }

    /* Mobile Sidebar */

    @media (max-width: 768px) {

        .nx-dashboard__sidebar {
            position: fixed;
            top: 0;
            left: 0;
            z-index: 1000;
            height: 100vh;
        }

        .nx-dashboard.is-nav-closed-mobile
        .nx-dashboard__sidebar {
            transform: translateX(-100%);
            visibility: hidden;
            pointer-events: none;
        }

        .nx-dashboard__main {
            padding: 16px;
        }
    }
</style>