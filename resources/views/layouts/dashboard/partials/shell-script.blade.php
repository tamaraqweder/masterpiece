<script>
    document.addEventListener('DOMContentLoaded', function () {

        const dashboard = document.getElementById('nxDashboard');
        const toggle = document.getElementById('sidebarToggle');

        if (!dashboard || !toggle) {
            return;
        }

        const mobile = window.matchMedia('(max-width: 768px)');

        if (mobile.matches) {
            dashboard.classList.add('is-nav-closed-mobile');
        }

        toggle.addEventListener('click', function () {

            if (mobile.matches) {
                dashboard.classList.toggle('is-nav-closed-mobile');
            } else {
                dashboard.classList.toggle('is-nav-collapsed');
            }

        });

        mobile.addEventListener('change', function (event) {
            dashboard.classList.remove('is-nav-collapsed');

            dashboard.classList.toggle(
                'is-nav-closed-mobile',
                event.matches
            );
        });

    });
</script>