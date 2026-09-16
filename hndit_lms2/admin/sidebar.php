<?php
$currentPage = basename($_SERVER['PHP_SELF']);

$navItems = [
    ['href' => 'dashboard.php',    'icon' => 'fas fa-chart-line',   'label' => 'Dashboard'],
    ['href' => 'students.php',     'icon' => 'fas fa-users',        'label' => 'Users'],
    ['href' => 'courses.php',      'icon' => 'fas fa-book-open',    'label' => 'Subjects'],
    ['href' => 'materials.php',    'icon' => 'fas fa-folder-open',  'label' => 'Materials'],
    ['href' => 'assignments.php',  'icon' => 'fas fa-tasks',        'label' => 'Assignments'],
    ['href' => 'submissions.php',  'icon' => 'fas fa-inbox',        'label' => 'Submissions'],
    ['href' => 'announcements.php','icon' => 'fas fa-bullhorn',     'label' => 'Announcements'],
    ['href' => 'reports.php',      'icon' => 'fas fa-chart-pie',    'label' => 'Reports'],
    ['href' => 'https://hndit-kegalle.blogspot.com', 'icon' => 'fas fa-blog', 'label' => 'Study Blog', 'target' => '_blank'],
];
?>
<aside class="sidebar">

    <!-- Logo -->
    <div class="sidebar-logo">
        <div class="sidebar-logo-icon">
            <i class="fas fa-shield-alt"></i>
        </div>
        <div class="sidebar-logo-text">
            <span>HNDIT LMS</span>
            <span>Admin Portal</span>
        </div>
    </div>

    <!-- Navigation -->
    <nav class="sidebar-nav">
        <div class="nav-section-label">Main Menu</div>
        <?php foreach ($navItems as $item):
            $isActive = ($currentPage === $item['href']);
        ?>
        <a href="<?php echo $item['href']; ?>"
           class="nav-item <?php echo $isActive ? 'active' : ''; ?>"
           <?php echo isset($item['target']) ? 'target="'.$item['target'].'"' : ''; ?>>
            <i class="<?php echo $item['icon']; ?>"></i>
            <?php echo $item['label']; ?>
        </a>
        <?php endforeach; ?>
    </nav>

    <!-- Footer: Admin card + Logout -->
    <div class="sidebar-footer">
        <div class="sidebar-admin-card">
            <div class="sidebar-admin-avatar">
                <?php echo strtoupper(substr($user_name, 0, 1)); ?>
            </div>
            <div class="sidebar-admin-info">
                <span><?php echo htmlspecialchars($user_name); ?></span>
                <span>Administrator</span>
            </div>
        </div>
        <a href="../logout.php"
           class="sidebar-logout-btn"
           onclick="return confirm('Are you sure you want to logout?');">
            <i class="fas fa-sign-out-alt"></i> Sign Out
        </a>
    </div>

</aside>
