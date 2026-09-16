<?php
session_start();
require_once '../config/db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'student') {
    header("Location: ../login.php");
    exit;
}

$user_id      = $_SESSION['user_id'];
$user_name    = $_SESSION['user_name'];
$currentPage  = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="HNDIT LMS Student Portal — ATI Kegalle">
    <title>HNDIT LMS - Kegalle</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="../assets/css/portal.css">
    <link rel="icon" type="image/png" href="../assets/images/logo.png">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="../assets/js/portal-theme.js"></script>
    <script src="../assets/js/portal.js" defer></script>
</head>
<body class="portal-page">
    <div class="scroll-progress" id="scrollProgress" aria-hidden="true"></div>

    <nav class="glass-navbar" id="portalNavbar">
        <div class="nav-left">
            <a href="dashboard.php" class="nav-logo">
                <i class="fas fa-graduation-cap"></i> HNDIT LMS
            </a>
            <button class="nav-toggle" id="nav-toggle" aria-label="Toggle navigation" aria-expanded="false">
                <i class="fas fa-bars"></i>
            </button>
        </div>

        <ul class="nav-links" id="nav-links" role="list">
            <li><a href="dashboard.php"    <?php if($currentPage==='dashboard.php')    echo 'class="active"'; ?>>Home</a></li>
            <li><a href="materials.php"    <?php if($currentPage==='materials.php' || $currentPage==='materials_subjects.php' || $currentPage==='materials_view.php') echo 'class="active"'; ?>>Materials</a></li>
            <li><a href="assignments.php"  <?php if($currentPage==='assignments.php' || $currentPage==='assignments_semester.php') echo 'class="active"'; ?>>Assignments</a></li>
            <li><a href="announcements.php"<?php if($currentPage==='announcements.php') echo 'class="active"'; ?>>Announcements</a></li>
            <li><a href="about.php"<?php if($currentPage==='about.php') echo 'class="active"'; ?>>About</a></li>
        </ul>

        <div class="nav-actions">
            <button type="button" id="theme-toggle" class="theme-toggle-btn" aria-label="Switch theme" title="Switch theme">
                <i class="fas fa-sun"></i>
            </button>
            <div class="user-profile-menu">
                <button type="button" class="user-profile-trigger" aria-haspopup="true" aria-expanded="false">
                    <div class="avatar"><?php echo strtoupper(substr($user_name, 0, 1)); ?></div>
                    <span><?php echo htmlspecialchars($user_name); ?></span>
                    <i class="fas fa-chevron-down" style="font-size:0.7rem;opacity:0.6;" aria-hidden="true"></i>
                </button>
                <ul class="dropdown-menu-list" role="menu">
                    <li><a href="profile.php"><i class="fas fa-user-circle"></i> My Profile</a></li>
                    <li><a href="results.php"><i class="fas fa-chart-line"></i> Exam Results</a></li>
                    <li><hr style="border:0;border-top:1px solid var(--card-border);margin:5px 0;"></li>
                    <li><a href="../logout.php" style="color:var(--danger-color);">
                        <i class="fas fa-sign-out-alt"></i> Logout</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <script>
    (function () {
        const toggle = document.getElementById('nav-toggle');
        const links  = document.getElementById('nav-links');
        if (!toggle || !links) return;

        toggle.addEventListener('click', function (e) {
            e.stopPropagation();
            const open = links.classList.toggle('active');
            toggle.setAttribute('aria-expanded', open);
            toggle.querySelector('i').className = open ? 'fas fa-times' : 'fas fa-bars';
        });

        document.addEventListener('click', function (e) {
            if (links.classList.contains('active') &&
                !links.contains(e.target) &&
                !toggle.contains(e.target)) {
                links.classList.remove('active');
                toggle.setAttribute('aria-expanded', 'false');
                toggle.querySelector('i').className = 'fas fa-bars';
            }
        });

        /* Close menu when a nav link is clicked */
        links.querySelectorAll('a').forEach(function (a) {
            a.addEventListener('click', function () {
                links.classList.remove('active');
                toggle.setAttribute('aria-expanded', 'false');
                toggle.querySelector('i').className = 'fas fa-bars';
            });
        });

        // Profile dropdown (student) — click toggle with outside click and Escape
        document.querySelectorAll('.user-profile-menu').forEach(function(menu){
            var trigger = menu.querySelector('.user-profile-trigger');
            var list = menu.querySelector('.dropdown-menu-list');
            if(!trigger || !list) return;

            trigger.addEventListener('click', function(ev){
                ev.preventDefault(); ev.stopPropagation();
                var open = menu.classList.toggle('open');
                trigger.setAttribute('aria-expanded', open ? 'true' : 'false');
            });

            list.addEventListener('click', function(ev){ ev.stopPropagation(); });
        });

        document.addEventListener('click', function(){
            document.querySelectorAll('.user-profile-menu.open').forEach(function(menu){
                menu.classList.remove('open');
                var tr = menu.querySelector('.user-profile-trigger');
                if(tr) tr.setAttribute('aria-expanded','false');
            });
        });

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

    <div class="layout-container">
