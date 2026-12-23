<?php
/**
 * Admin Panel Shared Layout Bottom
 */
?>
        </main>

        <div class="page-bottom-wave" aria-hidden="true">
            <svg viewBox="0 0 390 170" width="100%" height="100%" preserveAspectRatio="none">
                <path d="M55,170 C150,152 215,92 295,62 C335,48 368,26 390,0 L390,170 Z" fill="rgba(240, 120, 0, 0.18)"/>
                <path d="M115,170 C190,145 235,95 315,78 C348,71 372,58 390,42 L390,170 Z" fill="#F07800"/>
                <path d="M160,170 C235,148 280,108 390,118 L390,170 Z" fill="#F7941D"/>
            </svg>
        </div>
    </div>
</div>

<script src="<?= e(asset_url('assets/js/bootstrap.bundle.min.js')) ?>"></script>
<script>
    function toggleAdminSidebar(forceState) {
        const sidebar = document.getElementById('adminSidebar');
        const backdrop = document.getElementById('sidebarBackdrop');
        if (!sidebar || !backdrop) return;
        const shouldOpen = typeof forceState === 'boolean' ? forceState : !sidebar.classList.contains('open');
        sidebar.classList.toggle('open', shouldOpen);
        backdrop.classList.toggle('show', shouldOpen);
    }
    document.addEventListener('DOMContentLoaded', function () {
        const sidebar = document.getElementById('adminSidebar');
        if (sidebar) {
            sidebar.querySelectorAll('a.nav-link, a.sidebar-sublink').forEach(function (link) {
                link.addEventListener('click', function () {
                    if (window.innerWidth < 992) toggleAdminSidebar(false);
                });
            });
        }
    });
    document.addEventListener('keydown', function (e) { if (e.key === 'Escape') toggleAdminSidebar(false); });
    document.addEventListener('show.bs.modal', function (e) {
        if (e.target && e.target.parentElement !== document.body) {
            document.body.appendChild(e.target);
        }
    });
</script>
<?= $adminExtraScripts ?? '' ?>
</body>
</html>
