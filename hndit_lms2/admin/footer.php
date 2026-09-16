    </div><!-- /layout-container -->

    <script>
    (function () {
        // Immediately remove any stale 'show' class before paint
        var ov  = document.getElementById('sidebarOverlay');
        var sb  = document.querySelector('.sidebar');
        if (ov) ov.classList.remove('show');
        if (sb) sb.classList.remove('show');
    })();

    document.addEventListener('DOMContentLoaded', function () {
        var btn     = document.getElementById('mobileToggleBtn');
        var sidebar = document.querySelector('.sidebar');
        var overlay = document.getElementById('sidebarOverlay');

        if (!btn || !sidebar || !overlay) return;

        function openSidebar() {
            sidebar.classList.add('show');
            overlay.classList.add('show');
            btn.querySelector('i').className = 'fas fa-times';
            document.body.style.overflow = 'hidden';
        }

        function closeSidebar() {
            sidebar.classList.remove('show');
            overlay.classList.remove('show');
            btn.querySelector('i').className = 'fas fa-bars';
            document.body.style.overflow = '';
        }

        btn.addEventListener('click', function () {
            sidebar.classList.contains('show') ? closeSidebar() : openSidebar();
        });

        overlay.addEventListener('click', closeSidebar);

        // Close sidebar on nav link click (mobile UX)
        document.querySelectorAll('.nav-item').forEach(function (link) {
            link.addEventListener('click', function () {
                if (window.innerWidth <= 768) closeSidebar();
            });
        });

        // Close on Escape key
        document.addEventListener('keydown', function (e) {
            if ((e.key === 'Escape' || e.key === 'Esc') && sidebar.classList.contains('show')) {
                closeSidebar();
            }
        });
    });
    </script>
</body>
</html>
