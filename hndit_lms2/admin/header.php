<?php
session_start();
require_once '../config/db.php';

// Check if user is logged in and is an admin
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'admin') {
    header("Location: ../login.php");
    exit;
}

$user_id   = $_SESSION['user_id'];
$user_name = $_SESSION['user_name'];
$user_initial = strtoupper(substr($user_name, 0, 1));
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HNDIT Kegalle - Admin</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="icon" type="image/png" href="../assets/images/logo.png">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="../assets/js/theme.js"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        /* ═══════════════════════════════════════════════════
           ADMIN PANEL — PROFESSIONAL DESIGN SYSTEM
        ═══════════════════════════════════════════════════ */

        :root {
            --admin-bg:        radial-gradient(circle at top left, #0e172a 0%, #060a14 70%, #020307 100%);
            --admin-surface:   #0d1424;
            --admin-surface2:  #111827;
            --admin-border:    rgba(255,255,255,0.07);
            --admin-accent:    #10b981;
            --admin-accent2:   #059669;
            --admin-glow:      rgba(16,185,129,0.25);
            --admin-text:      #f1f5f9;
            --admin-muted:     #64748b;
            --admin-danger:    #f87171;
            --admin-blue:      #3b82f6;
            --admin-purple:    #8b5cf6;
            --admin-amber:     #f59e0b;
            --sidebar-w:       260px;
        }

        [data-theme="light"] {
            --admin-bg:        radial-gradient(circle at top left, #eef2f7 0%, #f8fafc 70%, #f1f5f9 100%);
            --admin-surface:   #ffffff;
            --admin-surface2:  #f8fafc;
            --admin-border:    rgba(15, 23, 42, 0.08);
            --admin-accent:    #059669;
            --admin-accent2:   #047857;
            --admin-glow:      rgba(5, 150, 105, 0.18);
            --admin-text:      #0f172a;
            --admin-muted:     #64748b;
            --admin-danger:    #dc2626;
            --admin-blue:      #2563eb;
            --admin-purple:    #7c3aed;
            --admin-amber:     #d97706;
        }

        [data-theme="light"] .topbar {
            background: rgba(255, 255, 255, 0.92);
        }

        [data-theme="light"] .dropdown-menu-list {
            background: #ffffff;
            border-color: rgba(15, 23, 42, 0.1);
            box-shadow: 0 12px 40px rgba(15, 23, 42, 0.12);
        }

        [data-theme="light"] .dropdown-menu-list li a {
            color: #475569;
        }

        [data-theme="light"] .dropdown-menu-list li a:hover {
            background: rgba(5, 150, 105, 0.08);
            color: var(--admin-text);
        }

        [data-theme="light"] .glass-input,
        [data-theme="light"] select.glass-input option {
            background: #ffffff;
            color: var(--admin-text);
        }

        [data-theme="light"] .edit-modal {
            background: #ffffff;
            border-color: rgba(15, 23, 42, 0.1);
        }

        * { margin:0; padding:0; box-sizing:border-box; }

        body {
            font-family: 'Outfit', sans-serif;
            background: var(--admin-bg);
            background-attachment: fixed;
            color: var(--admin-text);
            min-height: 100vh;
            padding-top: 0;
            display: block;
        }

        /* ── SCROLLBAR ─────────────────────────────────── */
        ::-webkit-scrollbar { width: 6px; height: 6px; }
        ::-webkit-scrollbar-track { background: var(--admin-surface); }
        ::-webkit-scrollbar-thumb { background: rgba(16,185,129,0.4); border-radius: 3px; }
        ::-webkit-scrollbar-thumb:hover { background: var(--admin-accent); }

        /* ── LAYOUT ────────────────────────────────────── */
        .layout-container {
            display: flex;
            min-height: 100vh;
        }

        /* ═══════════════════════════════════════════════
           SIDEBAR
        ═══════════════════════════════════════════════ */
        .sidebar {
            width: var(--sidebar-w);
            background: var(--admin-surface);
            border-right: 1px solid var(--admin-border);
            position: fixed;
            height: 100vh;
            display: flex;
            flex-direction: column;
            overflow-y: auto;
            overflow-x: hidden;
            z-index: 100;
            transition: width 0.3s ease, transform 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        /* Sidebar top glow line */
        .sidebar::before {
            content: '';
            position: absolute;
            top: 0; left: 0; right: 0;
            height: 2px;
            background: linear-gradient(90deg, transparent, var(--admin-accent), transparent);
        }

        /* ── Sidebar Logo ─────────────────────────────── */
        .sidebar-logo {
            padding: 28px 22px 24px;
            border-bottom: 1px solid var(--admin-border);
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .sidebar-logo-icon {
            width: 38px;
            height: 38px;
            background: linear-gradient(135deg, var(--admin-accent), #06b6d4);
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1rem;
            color: white;
            flex-shrink: 0;
            box-shadow: 0 4px 14px var(--admin-glow);
        }

        .sidebar-logo-text {
            display: flex;
            flex-direction: column;
        }

        .sidebar-logo-text span:first-child {
            font-size: 0.95rem;
            font-weight: 700;
            color: var(--admin-text);
            letter-spacing: 0.3px;
        }

        .sidebar-logo-text span:last-child {
            font-size: 0.72rem;
            color: var(--admin-accent);
            font-weight: 500;
            letter-spacing: 0.5px;
            text-transform: uppercase;
        }

        /* ── Sidebar Nav Section Labels ─────────────────── */
        .nav-section-label {
            padding: 20px 22px 8px;
            font-size: 0.68rem;
            font-weight: 700;
            letter-spacing: 1.2px;
            text-transform: uppercase;
            color: var(--admin-muted);
        }

        /* ── Sidebar Nav Items ──────────────────────────── */
        .sidebar-nav {
            flex: 1;
            padding: 10px 12px;
        }

        .nav-item {
            display: flex;
            align-items: center;
            padding: 11px 14px;
            margin-bottom: 3px;
            border-radius: 10px;
            color: #94a3b8;
            text-decoration: none;
            font-weight: 500;
            font-size: 0.9rem;
            transition: all 0.2s ease;
            position: relative;
            gap: 12px;
        }

        .nav-item:hover {
            background: rgba(16,185,129,0.08);
            color: var(--admin-text);
        }

        .nav-item.active {
            background: linear-gradient(135deg, rgba(16,185,129,0.18), rgba(6,182,212,0.1));
            color: var(--admin-accent);
            font-weight: 600;
        }

        .nav-item.active::before {
            content: '';
            position: absolute;
            left: 0; top: 50%;
            transform: translateY(-50%);
            width: 3px;
            height: 60%;
            background: var(--admin-accent);
            border-radius: 0 3px 3px 0;
        }

        .nav-item i {
            width: 18px;
            text-align: center;
            font-size: 0.95rem;
            flex-shrink: 0;
        }

        .nav-badge {
            margin-left: auto;
            background: rgba(16,185,129,0.15);
            color: var(--admin-accent);
            font-size: 0.7rem;
            font-weight: 700;
            padding: 2px 7px;
            border-radius: 10px;
        }

        /* ── Sidebar Footer (Admin Profile) ─────────────── */
        .sidebar-footer {
            padding: 16px 12px;
            border-top: 1px solid var(--admin-border);
        }

        .sidebar-admin-card {
            display: flex;
            align-items: center;
            gap: 11px;
            padding: 12px 14px;
            border-radius: 12px;
            background: rgba(255,255,255,0.03);
            border: 1px solid var(--admin-border);
            margin-bottom: 8px;
        }

        .sidebar-admin-avatar {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--admin-accent), #06b6d4);
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            font-size: 0.9rem;
            color: white;
            flex-shrink: 0;
        }

        .sidebar-admin-info {
            flex: 1;
            min-width: 0;
        }

        .sidebar-admin-info span:first-child {
            display: block;
            font-weight: 600;
            font-size: 0.85rem;
            color: var(--admin-text);
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .sidebar-admin-info span:last-child {
            font-size: 0.72rem;
            color: var(--admin-accent);
        }

        .sidebar-logout-btn {
            display: flex;
            align-items: center;
            gap: 10px;
            width: 100%;
            padding: 10px 14px;
            border-radius: 10px;
            background: rgba(248,113,113,0.06);
            border: 1px solid rgba(248,113,113,0.12);
            color: #f87171;
            font-size: 0.88rem;
            font-weight: 500;
            text-decoration: none;
            transition: all 0.2s ease;
            cursor: pointer;
        }

        .sidebar-logout-btn:hover {
            background: rgba(248,113,113,0.14);
            border-color: rgba(248,113,113,0.3);
            color: #fca5a5;
        }

        /* ═══════════════════════════════════════════════
           MAIN CONTENT AREA
        ═══════════════════════════════════════════════ */
        .main-content {
            flex: 1;
            margin-left: var(--sidebar-w);
            min-height: 100vh;
            background: var(--admin-bg);
            display: flex;
            flex-direction: column;
        }

        /* ═══════════════════════════════════════════════
           TOPBAR
        ═══════════════════════════════════════════════ */
        .topbar {
            position: sticky;
            top: 0;
            z-index: 90;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 32px;
            height: 68px;
            background: rgba(6,10,20,0.85);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border-bottom: 1px solid var(--admin-border);
        }

        .topbar-left h2 {
            font-size: 1.2rem;
            font-weight: 700;
            color: var(--admin-text);
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .topbar-left p {
            font-size: 0.8rem;
            color: var(--admin-muted);
            margin-top: 1px;
        }

        .topbar-right {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        /* ── Topbar Search ──────────────────────────────── */
        .topbar-search {
            display: flex;
            align-items: center;
            gap: 8px;
            background: rgba(255,255,255,0.04);
            border: 1px solid var(--admin-border);
            border-radius: 10px;
            padding: 8px 14px;
            transition: all 0.2s;
        }

        .topbar-search:focus-within {
            border-color: var(--admin-accent);
            background: rgba(16,185,129,0.05);
        }

        .topbar-search input {
            background: none;
            border: none;
            outline: none;
            color: var(--admin-text);
            font-size: 0.85rem;
            width: 160px;
            font-family: 'Outfit', sans-serif;
        }

        .topbar-search input::placeholder { color: var(--admin-muted); }
        .topbar-search i { color: var(--admin-muted); font-size: 0.85rem; }

        /* ── Topbar Icon Buttons ────────────────────────── */
        .topbar-icon-btn {
            position: relative;
            width: 40px;
            height: 40px;
            border-radius: 10px;
            background: rgba(255,255,255,0.04);
            border: 1px solid var(--admin-border);
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--admin-muted);
            cursor: pointer;
            transition: all 0.2s ease;
            font-size: 1rem;
        }

        .topbar-icon-btn:hover {
            background: rgba(16,185,129,0.1);
            border-color: var(--admin-accent);
            color: var(--admin-accent);
        }

        .topbar-badge {
            position: absolute;
            top: -4px; right: -4px;
            background: #ef4444;
            color: white;
            font-size: 0.6rem;
            font-weight: 700;
            width: 16px; height: 16px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            border: 2px solid var(--admin-bg);
        }

        /* ── Topbar Profile Dropdown ────────────────────── */
        .user-profile-menu {
            position: relative;
            z-index: 200;
        }

        .user-profile-trigger {
            display: flex;
            align-items: center;
            gap: 9px;
            padding: 6px 14px 6px 6px;
            border-radius: 12px;
            border: 1px solid var(--admin-border);
            background: rgba(255,255,255,0.04);
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .user-profile-trigger:hover {
            border-color: var(--admin-accent);
            background: rgba(16,185,129,0.08);
        }

        .user-profile-trigger .avatar {
            width: 32px;
            height: 32px;
            border-radius: 9px;
            background: linear-gradient(135deg, var(--admin-accent), #06b6d4);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.85rem;
            font-weight: 700;
            color: white;
            flex-shrink: 0;
        }

        .user-profile-trigger .trigger-name {
            font-size: 0.88rem;
            font-weight: 600;
            color: var(--admin-text);
            max-width: 110px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .user-profile-trigger .trigger-role {
            font-size: 0.72rem;
            color: var(--admin-accent);
        }

        .user-profile-trigger .chevron {
            color: var(--admin-muted);
            font-size: 0.7rem;
            transition: transform 0.2s;
        }

        .dropdown-menu-list {
            position: absolute;
            top: calc(100% + 10px);
            right: 0;
            width: 220px;
            background: #0f1a2e;
            border: 1px solid rgba(16,185,129,0.2);
            border-radius: 14px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.7), 0 0 0 1px rgba(255,255,255,0.03);
            padding: 8px;
            list-style: none;
            display: block; /* keep in flow but hidden via opacity/visibility for transitions */
            z-index: 1100;
            opacity: 0;
            transform: translateY(-6px) scale(0.98);
            pointer-events: none;
            visibility: hidden;
            transition: opacity 200ms cubic-bezier(0.2,0,0.2,1), transform 200ms cubic-bezier(0.2,0,0.2,1);
        }

        .user-profile-menu.open .dropdown-menu-list {
            opacity: 1;
            transform: translateY(0) scale(1);
            pointer-events: auto;
            visibility: visible;
            animation: dropIn 0.18s cubic-bezier(0.34,1.56,0.64,1) forwards;
        }

        .user-profile-menu .chevron { transition: transform 0.2s; }
        .user-profile-menu.open .chevron { transform: rotate(180deg); }

        .dropdown-menu-list li a {
            display: flex;
            align-items: center;
            gap: 11px;
            padding: 10px 14px;
            border-radius: 9px;
            color: #94a3b8;
            text-decoration: none;
            font-size: 0.88rem;
            font-weight: 500;
            transition: all 0.15s ease;
        }

        .dropdown-menu-list li a:hover {
            background: rgba(16,185,129,0.1);
            color: var(--admin-text);
        }

        .dropdown-menu-list li a i { width: 16px; text-align: center; }
        .dropdown-menu-list .menu-divider {
            border: none;
            border-top: 1px solid var(--admin-border);
            margin: 6px 0;
        }
        .dropdown-menu-list .logout-link { color: var(--admin-danger) !important; }
        .dropdown-menu-list .logout-link:hover { background: rgba(248,113,113,0.1) !important; }

        /* ═══════════════════════════════════════════════
           PAGE CONTENT WRAPPER
        ═══════════════════════════════════════════════ */
        .page-content {
            padding: 30px 32px;
            flex: 1;
        }

        /* ═══════════════════════════════════════════════
           GLASS PANELS (override for admin)
        ═══════════════════════════════════════════════ */
        .glass-panel {
            background: var(--admin-surface);
            border: 1px solid var(--admin-border);
            border-radius: 16px;
            box-shadow: 0 4px 24px rgba(0,0,0,0.3);
        }

        /* ═══════════════════════════════════════════════
           STAT CARDS
        ═══════════════════════════════════════════════ */
        .card-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 18px;
            margin-bottom: 28px;
        }

        .stat-card {
            background: var(--admin-surface);
            border: 1px solid var(--admin-border);
            border-radius: 16px;
            padding: 22px;
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            transition: transform 0.25s ease, box-shadow 0.25s ease;
            position: relative;
            overflow: hidden;
        }

        .stat-card::after {
            content: '';
            position: absolute;
            bottom: 0; left: 0; right: 0;
            height: 2px;
            background: var(--stat-color, var(--admin-accent));
            opacity: 0.6;
        }

        .stat-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 12px 40px rgba(0,0,0,0.4);
            border-color: rgba(255,255,255,0.12);
        }

        .stat-card-info p {
            font-size: 0.82rem;
            color: var(--admin-muted);
            margin-bottom: 6px;
            font-weight: 500;
        }

        .stat-card-info h3 {
            font-size: 2rem;
            font-weight: 800;
            color: var(--admin-text);
            line-height: 1;
        }

        .stat-card-info .stat-trend {
            font-size: 0.75rem;
            margin-top: 6px;
            color: var(--admin-accent);
        }

        .stat-card-icon {
            width: 46px;
            height: 46px;
            border-radius: 12px;
            background: var(--stat-bg, rgba(16,185,129,0.12));
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.2rem;
            color: var(--stat-color, var(--admin-accent));
            flex-shrink: 0;
        }

        /* ═══════════════════════════════════════════════
           TABLES
        ═══════════════════════════════════════════════ */
        .admin-table {
            width: 100%;
            border-collapse: collapse;
        }

        .admin-table thead tr {
            border-bottom: 1px solid var(--admin-border);
        }

        .admin-table th {
            padding: 12px 16px;
            text-align: left;
            font-size: 0.75rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.7px;
            color: var(--admin-muted);
            background: rgba(255,255,255,0.02);
        }

        .admin-table td {
            padding: 13px 16px;
            border-bottom: 1px solid var(--admin-border);
            font-size: 0.88rem;
            color: var(--admin-text);
            transition: background 0.15s;
        }

        .admin-table tbody tr:hover td {
            background: rgba(255,255,255,0.02);
        }

        .admin-table tbody tr:last-child td {
            border-bottom: none;
        }

        /* ═══════════════════════════════════════════════
           FORM INPUTS (admin override)
        ═══════════════════════════════════════════════ */
        .glass-input {
            width: 100%;
            padding: 10px 14px;
            border-radius: 10px;
            border: 1px solid rgba(255,255,255,0.08);
            background: rgba(255,255,255,0.04);
            color: var(--admin-text);
            font-family: 'Outfit', sans-serif;
            font-size: 0.88rem;
            outline: none;
            transition: all 0.2s ease;
        }

        .glass-input:focus {
            border-color: var(--admin-accent);
            background: rgba(16,185,129,0.05);
            box-shadow: 0 0 0 3px rgba(16,185,129,0.12);
        }

        .glass-input::placeholder { color: var(--admin-muted); }

        select.glass-input option {
            background: var(--admin-surface2);
            color: var(--admin-text);
        }

        /* ═══════════════════════════════════════════════
           ACTION BUTTONS
        ═══════════════════════════════════════════════ */
        .action-btn {
            padding: 6px 12px;
            border-radius: 7px;
            color: white;
            text-decoration: none;
            font-size: 0.78rem;
            font-weight: 600;
            margin-right: 4px;
            border: none;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 4px;
            transition: all 0.2s ease;
        }

        .action-btn:hover { transform: translateY(-1px); }
        .btn-edit   { background: rgba(59,130,246,0.2); color: #60a5fa; border: 1px solid rgba(59,130,246,0.3); }
        .btn-edit:hover { background: rgba(59,130,246,0.35); }
        .btn-delete { background: rgba(239,68,68,0.15); color: #f87171; border: 1px solid rgba(239,68,68,0.25); }
        .btn-delete:hover { background: rgba(239,68,68,0.3); }
        .btn-view   { background: rgba(245,158,11,0.15); color: #fbbf24; border: 1px solid rgba(245,158,11,0.25); }
        .btn-view:hover { background: rgba(245,158,11,0.3); }

        /* ── Glass Button ──────────────────────────── */
        .glass-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 10px 20px;
            border-radius: 10px;
            background: linear-gradient(135deg, var(--admin-accent), #06b6d4);
            color: white;
            font-weight: 600;
            font-size: 0.88rem;
            border: none;
            cursor: pointer;
            text-decoration: none;
            transition: all 0.25s ease;
            box-shadow: 0 4px 14px rgba(16,185,129,0.3);
        }

        .glass-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 24px rgba(16,185,129,0.45);
        }

        /* ═══════════════════════════════════════════════
           STATUS / TYPE BADGES
        ═══════════════════════════════════════════════ */
        .badge {
            display: inline-flex;
            align-items: center;
            padding: 3px 10px;
            border-radius: 20px;
            font-size: 0.72rem;
            font-weight: 700;
        }

        .badge-green  { background: rgba(16,185,129,0.12); color: #34d399; }
        .badge-blue   { background: rgba(59,130,246,0.12); color: #60a5fa; }
        .badge-purple { background: rgba(139,92,246,0.12); color: #a78bfa; }
        .badge-amber  { background: rgba(245,158,11,0.12); color: #fbbf24; }
        .badge-red    { background: rgba(239,68,68,0.12);  color: #f87171; }

        /* ═══════════════════════════════════════════════
           ANIMATIONS
        ═══════════════════════════════════════════════ */
        @keyframes dropIn {
            from { opacity:0; transform: translateY(-8px) scale(0.97); }
            to   { opacity:1; transform: translateY(0) scale(1); }
        }

        @keyframes fadeIn {
            from { opacity:0; transform: translateY(10px); }
            to   { opacity:1; transform: translateY(0); }
        }

        .fade-in { animation: fadeIn 0.4s ease forwards; }

        /* ═══════════════════════════════════════════════
           SUCCESS / ERROR ALERTS
        ═══════════════════════════════════════════════ */
        .admin-alert {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 13px 18px;
            border-radius: 12px;
            margin-bottom: 20px;
            font-size: 0.88rem;
            font-weight: 500;
        }

        .admin-alert-success {
            background: rgba(16,185,129,0.1);
            color: #34d399;
            border: 1px solid rgba(16,185,129,0.25);
        }

        .admin-alert-error {
            background: rgba(239,68,68,0.1);
            color: #f87171;
            border: 1px solid rgba(239,68,68,0.2);
        }

        /* ═══════════════════════════════════════════════
           RESPONSIVE DESIGN
        ═══════════════════════════════════════════════ */
        .mobile-toggle-btn {
            display: none;
            background: none;
            border: none;
            color: var(--admin-text);
            font-size: 1.2rem;
            cursor: pointer;
            padding: 5px;
            margin-right: 15px;
        }

        .sidebar-overlay {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(0, 0, 0, 0.5);
            backdrop-filter: blur(4px);
            z-index: 90;
            opacity: 0;
            transition: opacity 0.3s ease;
        }

        .sidebar-overlay.show {
            opacity: 1;
        }

        @media (max-width: 992px) {
            .card-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 768px) {
            .sidebar {
                transform: translateX(-100%);
                z-index: 1000;
            }
            .sidebar.show {
                transform: translateX(0);
            }
            .sidebar-overlay {
                z-index: 990;
            }
            .main-content {
                margin-left: 0 !important;
                width: 100%;
                overflow-x: hidden;
            }
            .mobile-toggle-btn {
                display: block;
            }
            .topbar {
                padding: 0 15px;
            }
            .topbar-left h2 {
                font-size: 1rem;
            }
            .topbar-left p {
                display: none;
            }
            .topbar-search {
                display: none;
            }
            .page-content {
                padding: 15px;
                width: 100%;
                overflow-x: hidden;
            }
            .card-grid {
                grid-template-columns: 1fr !important;
            }
            .user-profile-trigger .trigger-name, .user-profile-trigger .trigger-role {
                display: none;
            }
            .user-profile-trigger {
                padding: 4px;
            }
            .user-profile-trigger .chevron {
                display: none;
            }
            
            /* Force all grid containers to single column on mobile */
            div[style*="grid-template-columns"], .frow, .form-row {
                grid-template-columns: 1fr !important;
                gap: 15px !important;
            }

            /* Adjust flex containers that shouldn't wrap or need stacking */
            .edit-modal-head, .topbar {
                flex-wrap: wrap;
            }

            /* Modals */
            .edit-modal {
                width: 95%;
                margin: 10px;
                max-height: 90vh;
                overflow-y: auto;
            }

            /* Tables */
            .admin-table th, .admin-table td {
                padding: 8px 10px;
                font-size: 0.8rem;
            }
            
            /* Panel padding */
            .glass-panel {
                padding: 15px !important;
            }
            
            /* Action Buttons inside tables */
            .action-btn {
                padding: 4px 8px;
                font-size: 0.75rem;
                margin-bottom: 4px;
            }
        }
    </style>
</head>
<body>
    <div class="sidebar-overlay" id="sidebarOverlay"></div>
    <div class="layout-container">
