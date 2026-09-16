<?php
/**
 * admin/topbar.php — Reusable admin topbar
 * Usage: <?php $pageIcon=''; $pageTitle=''; $pageDesc=''; include 'topbar.php'; ?>
 */
$pageIcon  = $pageIcon  ?? 'fas fa-tachometer-alt';
$pageTitle = $pageTitle ?? 'Admin Panel';
$pageDesc  = $pageDesc  ?? '';
?>
<div class="topbar">
    <div class="topbar-left" style="display:flex;align-items:center;gap:12px;">
        <button class="mobile-toggle-btn" id="mobileToggleBtn" aria-label="Toggle sidebar">
            <i class="fas fa-bars"></i>
        </button>
        <div>
            <h2>
                <i class="<?php echo htmlspecialchars($pageIcon); ?>" style="color:var(--admin-accent);font-size:1rem;"></i>
                <?php echo htmlspecialchars($pageTitle); ?>
            </h2>
            <?php if ($pageDesc): ?>
            <p><?php echo htmlspecialchars($pageDesc); ?></p>
            <?php endif; ?>
        </div>
    </div>

    <div class="topbar-right">
        <button type="button" id="theme-toggle" class="theme-toggle-btn" aria-label="Switch theme" title="Switch theme">
            <i class="fas fa-sun"></i>
        </button>
        <div class="user-profile-menu">
            <button type="button" class="user-profile-trigger" aria-haspopup="true" aria-expanded="false">
                <div class="avatar"><?php echo $user_initial; ?></div>
                <div>
                    <div class="trigger-name"><?php echo htmlspecialchars($user_name); ?></div>
                    <div class="trigger-role">Administrator</div>
                </div>
                <i class="fas fa-chevron-down chevron" aria-hidden="true"></i>
            </button>
            <ul class="dropdown-menu-list" role="menu">
                <li><hr class="menu-divider"></li>
                <li>
                    <a href="../logout.php" class="logout-link"
                       onclick="return confirm('Sign out?');">
                        <i class="fas fa-sign-out-alt"></i> Sign Out
                    </a>
                </li>
            </ul>
        </div>
    </div>
</div>
<script>
// User profile dropdown — click toggle with outside-click and Escape handling
(function(){
    document.querySelectorAll('.user-profile-menu').forEach(function(menu){
        var trigger = menu.querySelector('.user-profile-trigger');
        var list = menu.querySelector('.dropdown-menu-list');
        if(!trigger || !list) return;

        // Toggle on trigger click
        trigger.addEventListener('click', function(ev){
            ev.preventDefault(); ev.stopPropagation();
            var opened = menu.classList.toggle('open');
            trigger.setAttribute('aria-expanded', opened ? 'true' : 'false');
        });

        // Prevent clicks inside the menu from closing it
        list.addEventListener('click', function(ev){ ev.stopPropagation(); });
    });

    // Close any open menus when clicking outside
    document.addEventListener('click', function(){
        document.querySelectorAll('.user-profile-menu.open').forEach(function(menu){
            menu.classList.remove('open');
            var tr = menu.querySelector('.user-profile-trigger');
            if(tr) tr.setAttribute('aria-expanded','false');
        });
    });

    // Close on Escape
    document.addEventListener('keydown', function(e){
        if (e.key === 'Escape' || e.key === 'Esc') {
            document.querySelectorAll('.user-profile-menu.open').forEach(function(menu){
                menu.classList.remove('open');
                var tr = menu.querySelector('.user-profile-trigger');
                if(tr) tr.setAttribute('aria-expanded','false');
            });
        }
    });
})();
</script>
