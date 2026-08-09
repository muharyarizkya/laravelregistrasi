<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Registrasi Mobile API Dashboard</title>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <!-- Leaflet Maps CSS & JS -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin="" />
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>

    <!-- CSS Styling (Premium Dark Mode & Modern Accents) -->
    <style>
        :root {
            --bg-primary: #0b0f19;
            --bg-secondary: #151c2c;
            --bg-tertiary: #1f293d;
            --accent-primary: #6366f1;
            --accent-primary-hover: #4f46e5;
            --accent-secondary: #ec4899;
            --accent-success: #10b981;
            --accent-danger: #ef4444;
            --text-main: #f3f4f6;
            --text-muted: #9ca3af;
            --border-color: rgba(255, 255, 255, 0.08);
            --font-sans: 'Plus Jakarta Sans', sans-serif;
            --font-display: 'Outfit', sans-serif;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            background-color: var(--bg-primary);
            color: var(--text-main);
            font-family: var(--font-sans);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            overflow-x: hidden;
        }

        /* Gradient Background Blob */
        .glow-blob {
            position: absolute;
            width: 500px;
            height: 500px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(99, 102, 241, 0.15) 0%, rgba(0,0,0,0) 70%);
            top: -100px;
            right: -100px;
            z-index: -1;
            pointer-events: none;
        }
        .glow-blob-2 {
            position: absolute;
            width: 400px;
            height: 400px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(236, 72, 153, 0.1) 0%, rgba(0,0,0,0) 70%);
            bottom: -50px;
            left: -100px;
            z-index: -1;
            pointer-events: none;
        }

        /* Header Nav Right */
        .header-actions {
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }

        .nav-icon-btn {
            background: var(--bg-tertiary);
            border: 1px solid var(--border-color);
            border-radius: 0.5rem;
            color: var(--text-main);
            padding: 0.5rem 0.75rem;
            font-size: 0.85rem;
            font-weight: 500;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            cursor: pointer;
            position: relative;
            transition: all 0.2s ease;
        }

        .nav-icon-btn:hover {
            border-color: var(--accent-primary);
            background: rgba(99, 102, 241, 0.1);
        }

        .badge-count {
            background: var(--accent-danger);
            color: white;
            font-size: 0.7rem;
            font-weight: 700;
            padding: 0.15rem 0.4rem;
            border-radius: 9999px;
            line-height: 1;
        }

        /* Sidebar Styles */
        .sidebar-overlay {
            position: fixed;
            inset: 0;
            background: rgba(11, 15, 25, 0.7);
            backdrop-filter: blur(4px);
            z-index: 200;
            opacity: 0;
            pointer-events: none;
            transition: opacity 0.3s ease;
        }

        .sidebar-overlay.active {
            opacity: 1;
            pointer-events: auto;
        }

        .sidebar-drawer {
            position: fixed;
            top: 0;
            left: 0;
            width: 320px;
            height: 100vh;
            background: var(--bg-secondary);
            border-right: 1px solid var(--border-color);
            z-index: 201;
            transform: translateX(-100%);
            transition: transform 0.3s cubic-bezier(0.16, 1, 0.3, 1);
            display: flex;
            flex-direction: column;
            box-shadow: 10px 0 30px rgba(0,0,0,0.5);
        }

        .sidebar-drawer.active {
            transform: translateX(0);
        }

        .sidebar-header {
            padding: 1.5rem;
            border-bottom: 1px solid var(--border-color);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .sidebar-menu {
            padding: 1rem;
            flex-grow: 1;
            display: flex;
            flex-direction: column;
            gap: 0.5rem;
            overflow-y: auto;
        }

        .sidebar-item {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            padding: 0.85rem 1rem;
            border-radius: 0.5rem;
            color: var(--text-main);
            text-decoration: none;
            font-weight: 500;
            font-size: 0.95rem;
            transition: all 0.2s ease;
            cursor: pointer;
        }

        .sidebar-item:hover, .sidebar-item.active {
            background: rgba(99, 102, 241, 0.15);
            color: var(--accent-primary);
            border: 1px solid rgba(99, 102, 241, 0.2);
        }


        .container {
            max-width: 1400px;
            width: 100%;
            margin: 2rem auto;
            padding: 0 2rem;
            flex-grow: 1;
            display: grid;
            grid-template-columns: 1fr;
            gap: 2rem;
        }

        @media (min-width: 1024px) {
            .container {
                grid-template-columns: 420px 1fr;
            }
        }

        /* Card Base Styles */
        .card {
            background-color: var(--bg-secondary);
            border: 1px solid var(--border-color);
            border-radius: 1rem;
            padding: 1.5rem;
            box-shadow: 0 10px 30px -10px rgba(0, 0, 0, 0.5);
            transition: all 0.3s ease;
        }

        .card:hover {
            border-color: rgba(99, 102, 241, 0.3);
        }

        .card-title {
            font-family: var(--font-display);
            font-size: 1.25rem;
            font-weight: 600;
            margin-bottom: 1.5rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            border-bottom: 1px solid var(--border-color);
            padding-bottom: 0.75rem;
        }

        /* Stats Grid */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 1rem;
            margin-bottom: 2rem;
        }

        @media (min-width: 768px) and (max-width: 1023px) {
            .stats-grid {
                grid-template-columns: repeat(4, 1fr);
            }
        }

        .stat-card {
            background: linear-gradient(135deg, rgba(21, 28, 44, 0.8) 0%, rgba(31, 41, 61, 0.5) 100%);
            border: 1px solid var(--border-color);
            border-radius: 0.75rem;
            padding: 1rem;
            text-align: center;
        }

        .stat-value {
            font-family: var(--font-display);
            font-size: 1.75rem;
            font-weight: 700;
            color: var(--accent-primary);
            margin-bottom: 0.25rem;
        }

        .stat-label {
            font-size: 0.8rem;
            color: var(--text-muted);
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }

        /* Form Controls */
        .form-group {
            margin-bottom: 1.25rem;
        }

        .form-group label {
            display: block;
            font-size: 0.85rem;
            font-weight: 500;
            margin-bottom: 0.5rem;
            color: var(--text-main);
        }

        .form-input {
            width: 100%;
            background-color: var(--bg-primary);
            border: 1px solid var(--border-color);
            border-radius: 0.5rem;
            padding: 0.75rem 1rem;
            color: var(--text-main);
            font-family: var(--font-sans);
            font-size: 0.9rem;
            transition: all 0.2s ease;
        }

        .form-input:focus {
            outline: none;
            border-color: var(--accent-primary);
            box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.15);
        }

        select.form-input {
            appearance: none;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 24 24' stroke='%239ca3af'%3E%3Cpath stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='M19 9l-7 7-7-7'/%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 1rem center;
            background-size: 1.25rem;
            padding-right: 2.5rem;
        }

        .switch-container {
            display: flex;
            align-items: center;
            justify-content: space-between;
            background-color: rgba(99, 102, 241, 0.05);
            border: 1px dashed rgba(99, 102, 241, 0.2);
            padding: 0.75rem 1rem;
            border-radius: 0.5rem;
            margin-bottom: 1.25rem;
        }

        .switch-label {
            font-size: 0.85rem;
            font-weight: 600;
            color: var(--accent-primary);
        }

        .switch {
            position: relative;
            display: inline-block;
            width: 44px;
            height: 24px;
        }

        .switch input {
            opacity: 0;
            width: 0;
            height: 0;
        }

        .slider {
            position: absolute;
            cursor: pointer;
            top: 0; left: 0; right: 0; bottom: 0;
            background-color: var(--bg-tertiary);
            transition: .3s;
            border-radius: 24px;
        }

        .slider:before {
            position: absolute;
            content: "";
            height: 18px;
            width: 18px;
            left: 3px;
            bottom: 3px;
            background-color: var(--text-main);
            transition: .3s;
            border-radius: 50%;
        }

        input:checked + .slider {
            background-color: var(--accent-primary);
        }

        input:checked + .slider:before {
            transform: translateX(20px);
        }

        /* Buttons */
        .btn {
            width: 100%;
            display: inline-flex;
            justify-content: center;
            align-items: center;
            gap: 0.5rem;
            padding: 0.85rem 1.5rem;
            font-family: var(--font-sans);
            font-size: 0.95rem;
            font-weight: 600;
            color: #fff;
            background: linear-gradient(135deg, var(--accent-primary) 0%, var(--accent-primary-hover) 100%);
            border: none;
            border-radius: 0.5rem;
            cursor: pointer;
            transition: all 0.2s ease;
            box-shadow: 0 4px 12px rgba(99, 102, 241, 0.25);
        }

        .btn:hover {
            transform: translateY(-1px);
            box-shadow: 0 6px 16px rgba(99, 102, 241, 0.35);
        }

        .btn:active {
            transform: translateY(1px);
        }

        .btn-secondary {
            background: var(--bg-tertiary);
            border: 1px solid var(--border-color);
            color: var(--text-main);
            box-shadow: none;
        }

        .btn-secondary:hover {
            background: rgba(255,255,255,0.05);
            box-shadow: none;
        }

        /* NIK verification feedback spinner */
        .nik-feedback {
            font-size: 0.8rem;
            margin-top: 0.35rem;
            display: flex;
            align-items: center;
            gap: 0.25rem;
        }
        .nik-checking { color: var(--accent-primary); }
        .nik-valid { color: var(--accent-success); }
        .nik-invalid { color: var(--accent-danger); }

        /* Custom Table Design */
        .table-responsive {
            width: 100%;
            overflow-x: auto;
            border-radius: 0.75rem;
            border: 1px solid var(--border-color);
            background-color: rgba(21, 28, 44, 0.4);
        }

        table {
            width: 100%;
            border-collapse: collapse;
            text-align: left;
            font-size: 0.9rem;
        }

        th {
            background-color: var(--bg-secondary);
            padding: 1rem;
            font-family: var(--font-display);
            font-weight: 600;
            color: var(--text-muted);
            border-bottom: 1px solid var(--border-color);
            text-transform: uppercase;
            font-size: 0.75rem;
            letter-spacing: 0.05em;
        }

        td {
            padding: 1rem;
            border-bottom: 1px solid var(--border-color);
            vertical-align: middle;
        }

        tr:last-child td {
            border-bottom: none;
        }

        tr:hover td {
            background-color: rgba(255, 255, 255, 0.02);
        }

        .text-bold {
            font-weight: 600;
            color: var(--text-main);
        }

        .badge {
            display: inline-block;
            padding: 0.25rem 0.5rem;
            border-radius: 0.35rem;
            font-size: 0.75rem;
            font-weight: 500;
        }

        .badge-info {
            background-color: rgba(99, 102, 241, 0.1);
            color: var(--accent-primary);
            border: 1px solid rgba(99, 102, 241, 0.2);
        }

        .badge-success {
            background-color: rgba(16, 185, 129, 0.1);
            color: var(--accent-success);
            border: 1px solid rgba(16, 185, 129, 0.2);
        }

        .badge-warning {
            background-color: rgba(245, 158, 11, 0.1);
            color: #f59e0b;
            border: 1px solid rgba(245, 158, 11, 0.2);
        }

        .action-btns {
            display: flex;
            gap: 0.5rem;
        }

        .icon-btn {
            background: none;
            border: 1px solid var(--border-color);
            border-radius: 0.375rem;
            color: var(--text-muted);
            width: 2rem;
            height: 2rem;
            display: inline-flex;
            justify-content: center;
            align-items: center;
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .icon-btn:hover {
            color: var(--accent-danger);
            border-color: rgba(239, 68, 68, 0.3);
            background: rgba(239, 68, 68, 0.05);
        }

        /* Custom Notification Toast */
        .toast {
            position: fixed;
            bottom: 2rem;
            right: 2rem;
            background-color: var(--bg-secondary);
            border-left: 4px solid var(--accent-success);
            padding: 1rem 1.5rem;
            border-radius: 0.5rem;
            box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.5);
            display: flex;
            align-items: center;
            gap: 0.75rem;
            z-index: 100;
            transform: translateY(150%);
            transition: all 0.3s cubic-bezier(0.16, 1, 0.3, 1);
        }

        .toast.show {
            transform: translateY(0);
        }

        .toast-title {
            font-weight: 600;
            margin-bottom: 0.25rem;
        }

        .toast-desc {
            font-size: 0.8rem;
            color: var(--text-muted);
        }

        /* Modal detail */
        .modal {
            position: fixed;
            inset: 0;
            background-color: rgba(11, 15, 25, 0.8);
            backdrop-filter: blur(4px);
            z-index: 1000;
            display: flex;
            align-items: center;
            justify-content: center;
            opacity: 0;
            pointer-events: none;
            transition: all 0.3s ease;
        }

        .modal.show {
            opacity: 1;
            pointer-events: auto;
        }

        .modal-content {
            background-color: var(--bg-secondary);
            border: 1px solid var(--border-color);
            border-radius: 1rem;
            width: 100%;
            max-width: 500px;
            padding: 1.75rem;
            box-shadow: 0 25px 50px -12px rgba(0,0,0,0.5);
            transform: scale(0.9);
            transition: all 0.3s cubic-bezier(0.34, 1.56, 0.64, 1);
        }

        .modal.show .modal-content {
            transform: scale(1);
        }

        .modal-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1.5rem;
        }

        .modal-title {
            font-family: var(--font-display);
            font-size: 1.25rem;
            font-weight: 700;
        }

        .detail-row {
            display: flex;
            flex-direction: column;
            border-bottom: 1px solid var(--border-color);
            padding: 0.75rem 0;
        }

        .detail-row:last-child {
            border-bottom: none;
        }

        .detail-label {
            font-size: 0.75rem;
            color: var(--text-muted);
            text-transform: uppercase;
            letter-spacing: 0.05em;
            margin-bottom: 0.25rem;
        }

        .detail-value {
            font-size: 0.95rem;
            font-weight: 500;
        }

        /* Footer */
        footer {
            border-top: 1px solid var(--border-color);
            padding: 2rem 0;
            text-align: center;
            color: var(--text-muted);
            font-size: 0.8rem;
            margin-top: auto;
        }
    </style>
</head>
<body>
    <div class="glow-blob"></div>
    <div class="glow-blob-2"></div>

    <!-- Sidebar & Overlay -->
    <div id="sidebar-overlay" class="sidebar-overlay" onclick="toggleSidebar(false)"></div>
    <aside id="sidebar-drawer" class="sidebar-drawer">
        <div class="sidebar-header">
            <div class="logo" style="font-size: 1.25rem;">
                RegistrasiMobile <span class="logo-badge">Menu</span>
            </div>
            <button onclick="toggleSidebar(false)" style="background:none; border:none; color:var(--text-muted); font-size:1.5rem; cursor:pointer;">&times;</button>
        </div>
        <div class="sidebar-menu">
            <div class="sidebar-item active" onclick="toggleSidebar(false); scrollToSection('overview-map');">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m3 9 9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg>
                Halaman Utama (Dashboard)
            </div>
            <div class="sidebar-item" onclick="toggleSidebar(false); openModalNotifikasi();">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M6 8a6 6 0 0 1 12 0c0 7 3 9 3 9H3s3-2 3-9"/><path d="M10.3 21a1.94 1.94 0 0 0 3.4 0"/></svg>
                Notifikasi Pelanggan
                <span id="sidebar-badge-count" class="badge-count" style="display:none; margin-left:auto;">0</span>
            </div>
            <div class="sidebar-item" onclick="toggleSidebar(false); openModalUpgradePaket();">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m13 2-2 10h3l-2 10 7-12h-4l2-8z"/></svg>
                Katalog & Upgrade Paket
            </div>
            <div class="sidebar-item" onclick="toggleSidebar(false); openModalTiketGangguan();">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14.7 6.3a1 1 0 0 0 0 1.4l1.6 1.6a1 1 0 0 0 1.4 0l3.77-3.77a6 6 0 0 1-7.94 7.94l-6.91 6.91a2.12 2.12 0 0 1-3-3l6.91-6.91a6 6 0 0 1 7.94-7.94l-3.76 3.76z"/></svg>
                Lapor Gangguan (Tiket)
            </div>
            <div class="sidebar-item" onclick="toggleSidebar(false); openModalPengumuman();">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"/><line x1="12" y1="2" x2="12" y2="4"/><line x1="12" y1="18" x2="12" y2="22"/></svg>
                Arsip Pengumuman
            </div>
            <div class="sidebar-item" onclick="toggleSidebar(false); openModalChat();">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
                Chat Admin (CS Support)
            </div>
        </div>
        <div style="padding: 1.5rem; border-top: 1px solid var(--border-color); font-size: 0.8rem; color: var(--text-muted); text-align: center;">
            WiFi Mobile App v2.0 • Status: Active
        </div>
    </aside>

    <header>
        <div class="nav-container">
            <div style="display: flex; align-items: center; gap: 1rem;">
                <button class="nav-icon-btn" onclick="toggleSidebar(true)" title="Buka Sidebar Menu">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="18" x2="21" y2="18"/></svg>
                </button>
                <div class="logo">
                    RegistrasiMobile <span class="logo-badge">Console</span>
                </div>
            </div>
            <div class="header-actions">
                <!-- Upgrade Paket Shortcut -->
                <button class="nav-icon-btn" onclick="openModalUpgradePaket()" title="Upgrade Paket Internet" style="background: linear-gradient(135deg, rgba(99, 102, 241, 0.2) 0%, rgba(236, 72, 153, 0.2) 100%); border-color: rgba(99, 102, 241, 0.4);">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="var(--accent-primary)" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m13 2-2 10h3l-2 10 7-12h-4l2-8z"/></svg>
                    <span>Upgrade Paket</span>
                </button>
                <!-- Pengumuman Shortcut -->
                <button class="nav-icon-btn" onclick="openModalPengumuman()" title="Semua Pengumuman">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M19 20H5a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h10a2 2 0 0 1 2 2v1m2 13a2 2 0 0 1-2-2V7m2 13a2 2 0 0 0 2-2V9a2 2 0 0 0-2-2h-2m-4-3H9M7 16h6M7 8h6m-6 4h4"/></svg>
                    <span style="display:none; @media(min-width: 768px){display:inline;}">Pengumuman</span>
                </button>
                <!-- Chat CS Shortcut -->
                <button class="nav-icon-btn" onclick="openModalChat()" title="Chat Live Admin CS">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
                    <span style="display:none; @media(min-width: 768px){display:inline;}">Chat CS</span>
                </button>
                <!-- Notifikasi Badge Icon -->
                <button class="nav-icon-btn" onclick="openModalNotifikasi()" title="Buka Daftar Notifikasi">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M6 8a6 6 0 0 1 12 0c0 7 3 9 3 9H3s3-2 3-9"/><path d="M10.3 21a1.94 1.94 0 0 0 3.4 0"/></svg>
                    <span id="header-badge-count" class="badge-count" style="display:none;">0</span>
                </button>
            </div>
        </div>
    </header>

    <div class="container">
        <!-- LEFT COLUMN: STATS & SIMULATOR FORM -->
        <aside style="display: flex; flex-direction: column; gap: 1.5rem;">
            <!-- Stats -->
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-value" id="stat-registrasi">0</div>
                    <div class="stat-label">Registrasi</div>
                </div>
                <div class="stat-card">
                    <div class="stat-value" id="stat-provinsi">0</div>
                    <div class="stat-label">Provinsi</div>
                </div>
                <div class="stat-card">
                    <div class="stat-value" id="stat-kabupaten">0</div>
                    <div class="stat-label">Kabupaten</div>
                </div>
                <div class="stat-card">
                    <div class="stat-value" id="stat-kecamatan">0</div>
                    <div class="stat-label">Kecamatan</div>
                </div>
            </div>

            <!-- Simulator Card -->
            <div class="card">
                <h2 class="card-title">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                    Simulasi Registrasi
                </h2>

                <form id="form-registrasi" onsubmit="handleFormSubmit(event)">
                    <div class="form-group">
                        <label for="nama_lengkap">Nama Lengkap</label>
                        <input type="text" id="nama_lengkap" class="form-input" placeholder="Masukkan nama lengkap" required>
                    </div>

                    <div class="form-group">
                        <label for="nik">NIK (16 Digit)</label>
                        <input type="text" id="nik" class="form-input" placeholder="Masukkan NIK" maxlength="16" required oninput="verifyNIK(this.value)">
                        <div id="nik-check-feedback" class="nik-feedback" style="display: none;"></div>
                    </div>

                    <div class="form-group">
                        <label for="nomor_hp">Nomor HP</label>
                        <input type="text" id="nomor_hp" class="form-input" placeholder="Contoh: 08123456789" required>
                    </div>

                    <div class="form-group">
                        <label for="password">Password (Min. 6 Karakter)</label>
                        <input type="password" id="password" class="form-input" placeholder="Masukkan password pendaftaran" required>
                    </div>

                    <!-- Switch Input Mode: Dropdown / Manual -->
                    <div class="switch-container">
                        <span class="switch-label">Ketik Alamat Secara Manual</span>
                        <label class="switch">
                            <input type="checkbox" id="toggle-alamat" onchange="toggleAddressInputMode(this.checked)">
                            <span class="slider"></span>
                        </label>
                    </div>

                    <!-- DROPDOWN WILAYAH (Default) -->
                    <div id="wrapper-dropdown-alamat">
                        <div class="form-group">
                            <label for="select-provinsi">Provinsi</label>
                            <select id="select-provinsi" class="form-input" onchange="loadKabupaten(this.value)">
                                <option value="">-- Pilih Provinsi --</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="select-kabupaten">Kabupaten / Kota</label>
                            <select id="select-kabupaten" class="form-input" onchange="loadKecamatan(this.value)" disabled>
                                <option value="">-- Pilih Kabupaten --</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="select-kecamatan">Kecamatan</label>
                            <select id="select-kecamatan" class="form-input" onchange="loadKelurahan(this.value)" disabled>
                                <option value="">-- Pilih Kecamatan --</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="select-kelurahan">Kelurahan / Desa</label>
                            <select id="select-kelurahan" class="form-input" onchange="onKelurahanSelected(this.value)" disabled>
                                <option value="">-- Pilih Kelurahan --</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="input-kodepos">Kode Pos</label>
                            <input type="text" id="input-kodepos" class="form-input" placeholder="Kode Pos otomatis" readonly>
                        </div>
                    </div>

                    <!-- MANUAL INPUT WILAYAH (Hidden by default) -->
                    <div id="wrapper-manual-alamat" style="display: none;">
                        <div class="form-group">
                            <label for="manual-provinsi">Nama Provinsi</label>
                            <input type="text" id="manual-provinsi" class="form-input" placeholder="Ketik provinsi manual">
                        </div>

                        <div class="form-group">
                            <label for="manual-kabupaten">Nama Kabupaten / Kota</label>
                            <input type="text" id="manual-kabupaten" class="form-input" placeholder="Ketik kabupaten manual">
                        </div>

                        <div class="form-group">
                            <label for="manual-kecamatan">Nama Kecamatan</label>
                            <input type="text" id="manual-kecamatan" class="form-input" placeholder="Ketik kecamatan manual">
                        </div>

                        <div class="form-group">
                            <label for="manual-kelurahan">Nama Kelurahan / Desa</label>
                            <input type="text" id="manual-kelurahan" class="form-input" placeholder="Ketik kelurahan manual">
                        </div>

                        <div class="form-group">
                            <label for="manual-kodepos">Kode Pos</label>
                            <input type="text" id="manual-kodepos" class="form-input" placeholder="Ketik kode pos manual">
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="alamat_lengkap">Alamat Lengkap / Detail Rumah</label>
                        <textarea id="alamat_lengkap" class="form-input" rows="3" placeholder="Masukkan alamat tinggal detail, RT/RW, nomor rumah..." required></textarea>
                    </div>

                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 0.75rem; margin-bottom: 1.25rem;">
                        <div class="form-group" style="margin-bottom: 0;">
                            <label for="latitude">Latitude</label>
                            <input type="text" id="latitude" class="form-input" placeholder="Otomatis dari pin map" readonly>
                        </div>
                        <div class="form-group" style="margin-bottom: 0;">
                            <label for="longitude">Longitude</label>
                            <input type="text" id="longitude" class="form-input" placeholder="Otomatis dari pin map" readonly>
                        </div>
                    </div>

                    <!-- Map Selection Card -->
                    <div class="form-group">
                        <label style="display: flex; justify-content: space-between; align-items: center;">
                            <span>Pin Lokasi Peta</span>
                            <span style="font-size: 0.75rem; color: var(--accent-primary); cursor: pointer; font-weight: 600;" onclick="getCurrentLocation()">📍 Gunakan GPS Saya</span>
                        </label>
                        <div id="selection-map" style="height: 220px; border-radius: 0.5rem; border: 1px solid var(--border-color); overflow: hidden; background: var(--bg-primary); margin-top: 0.5rem; position: relative; z-index: 10;"></div>
                        <p style="font-size: 0.75rem; color: var(--text-muted); margin-top: 0.35rem;">* Geser peta dan klik untuk menandai lokasi tinggal Anda.</p>
                    </div>

                    <button type="submit" class="btn">
                        Kirim Registrasi
                    </button>
                </form>
            </div>
        </aside>

        <!-- RIGHT COLUMN: RECORDS TABLE -->
        <main style="display: flex; flex-direction: column; gap: 1.5rem;">
            <!-- Map Overview -->
            <div class="card" style="padding: 1.5rem;">
                <h2 class="card-title" style="margin-bottom: 1rem; padding-bottom: 0.75rem;">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polygon points="3 6 9 3 15 6 21 3 21 18 15 21 9 18 3 21"/><line x1="9" y1="3" x2="9" y2="18"/><line x1="15" y1="6" x2="15" y2="21"/></svg>
                    Peta Sebaran Registrasi se-Indonesia
                </h2>
                <div id="overview-map" style="height: 350px; border-radius: 0.75rem; border: 1px solid var(--border-color); background: var(--bg-primary); position: relative; z-index: 10;"></div>
            </div>

            <div class="card" style="flex-grow: 1;">
                <h2 class="card-title">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
                    Data Hasil Registrasi
                </h2>

                <div class="table-responsive">
                    <table>
                        <thead>
                            <tr>
                                <th>Nama & NIK</th>
                                <th>Nomor HP</th>
                                <th>Wilayah Alamat</th>
                                <th>Alamat Lengkap</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody id="table-body">
                            <tr>
                                <td colspan="5" style="text-align: center; color: var(--text-muted); padding: 2rem;">
                                    Memuat data registrasi...
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </main>
    </div>

    <!-- Notification Toast -->
    <div id="toast-notify" class="toast">
        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="var(--accent-success)" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
        <div>
            <div class="toast-title" id="toast-title">Sukses!</div>
            <div class="toast-desc" id="toast-desc">Proses berhasil dilakukan.</div>
        </div>
    </div>

    <!-- Modal Detail -->
    <div id="modal-detail" class="modal" onclick="closeModal(event)">
        <div class="modal-content" onclick="event.stopPropagation()">
            <div class="modal-header">
                <h3 class="modal-title">Detail Registrasi</h3>
                <button onclick="document.getElementById('modal-detail').classList.remove('show')" style="background: none; border: none; color: var(--text-muted); font-size: 1.5rem; cursor: pointer;">&times;</button>
            </div>
            <div id="modal-body">
                <!-- Dynamically loaded -->
            </div>
            <div style="margin-top: 1.5rem;">
                <button class="btn btn-secondary" onclick="document.getElementById('modal-detail').classList.remove('show')">Tutup</button>
            </div>
        </div>
    </div>

    <!-- Modal Upgrade Paket -->
    <div id="modal-paket" class="modal" onclick="closeModalGeneric(event, 'modal-paket')">
        <div class="modal-content" style="max-width: 650px;" onclick="event.stopPropagation()">
            <div class="modal-header">
                <h3 class="modal-title" style="display:flex; align-items:center; gap:0.5rem;">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="var(--accent-primary)" stroke-width="2"><path d="m13 2-2 10h3l-2 10 7-12h-4l2-8z"/></svg>
                    Katalog & Upgrade Paket Internet
                </h3>
                <button onclick="document.getElementById('modal-paket').classList.remove('show')" style="background:none; border:none; color:var(--text-muted); font-size:1.5rem; cursor:pointer;">&times;</button>
            </div>
            <div id="modal-paket-body" style="max-height: 450px; overflow-y: auto; padding-right: 0.5rem;">
                <p style="text-align:center; color:var(--text-muted); padding:2rem;">Memuat daftar paket internet...</p>
            </div>
            <div style="margin-top: 1.5rem; text-align: right;">
                <button class="btn btn-secondary" onclick="document.getElementById('modal-paket').classList.remove('show')" style="width:auto;">Tutup</button>
            </div>
        </div>
    </div>

    <!-- Modal Notifikasi -->
    <div id="modal-notifikasi" class="modal" onclick="closeModalGeneric(event, 'modal-notifikasi')">
        <div class="modal-content" style="max-width: 550px;" onclick="event.stopPropagation()">
            <div class="modal-header">
                <h3 class="modal-title" style="display:flex; align-items:center; gap:0.5rem;">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M6 8a6 6 0 0 1 12 0c0 7 3 9 3 9H3s3-2 3-9"/><path d="M10.3 21a1.94 1.94 0 0 0 3.4 0"/></svg>
                    Daftar Notifikasi
                </h3>
                <button onclick="document.getElementById('modal-notifikasi').classList.remove('show')" style="background:none; border:none; color:var(--text-muted); font-size:1.5rem; cursor:pointer;">&times;</button>
            </div>
            <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:1rem; padding-bottom:0.5rem; border-bottom:1px solid var(--border-color);">
                <span style="font-size:0.85rem; color:var(--text-muted);" id="notif-unread-text">0 belum dibaca</span>
                <button onclick="markAllNotificationsAsRead()" style="background:none; border:none; color:var(--accent-primary); font-size:0.8rem; font-weight:600; cursor:pointer;">Tandai Semua Dibaca</button>
            </div>
            <div id="modal-notifikasi-body" style="max-height: 400px; overflow-y: auto; display:flex; flex-direction:column; gap:0.75rem;">
                <p style="text-align:center; color:var(--text-muted); padding:2rem;">Memuat notifikasi...</p>
            </div>
            <div style="margin-top: 1.5rem; text-align: right;">
                <button class="btn btn-secondary" onclick="document.getElementById('modal-notifikasi').classList.remove('show')" style="width:auto;">Tutup</button>
            </div>
        </div>
    </div>

    <!-- Modal Pengumuman (Lihat Semua) -->
    <div id="modal-pengumuman" class="modal" onclick="closeModalGeneric(event, 'modal-pengumuman')">
        <div class="modal-content" style="max-width: 600px;" onclick="event.stopPropagation()">
            <div class="modal-header">
                <h3 class="modal-title" style="display:flex; align-items:center; gap:0.5rem;">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M19 20H5a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h10a2 2 0 0 1 2 2v1m2 13a2 2 0 0 1-2-2V7m2 13a2 2 0 0 0 2-2V9a2 2 0 0 0-2-2h-2m-4-3H9M7 16h6M7 8h6m-6 4h4"/></svg>
                    Arsip Pengumuman Informasi
                </h3>
                <button onclick="document.getElementById('modal-pengumuman').classList.remove('show')" style="background:none; border:none; color:var(--text-muted); font-size:1.5rem; cursor:pointer;">&times;</button>
            </div>
            <div id="modal-pengumuman-body" style="max-height: 450px; overflow-y: auto; display:flex; flex-direction:column; gap:1rem;">
                <p style="text-align:center; color:var(--text-muted); padding:2rem;">Memuat pengumuman...</p>
            </div>
            <div style="margin-top: 1.5rem; text-align: right;">
                <button class="btn btn-secondary" onclick="document.getElementById('modal-pengumuman').classList.remove('show')" style="width:auto;">Tutup</button>
            </div>
        </div>
    </div>

    <!-- Modal Chat CS Admin (Real-time) -->
    <div id="modal-chat" class="modal" onclick="closeModalGeneric(event, 'modal-chat')">
        <div class="modal-content" style="max-width: 500px; padding:0; overflow:hidden;" onclick="event.stopPropagation()">
            <div class="modal-header" style="background:var(--bg-tertiary); padding:1.25rem 1.5rem; margin-bottom:0; border-bottom:1px solid var(--border-color);">
                <div style="display:flex; align-items:center; gap:0.75rem;">
                    <div style="position:relative;">
                        <div style="width:40px; height:40px; border-radius:50%; background:var(--accent-primary); display:flex; align-items:center; justify-content:center; color:white; font-weight:700;">CS</div>
                        <span style="position:absolute; bottom:0; right:0; width:10px; height:10px; border-radius:50%; background:var(--accent-success); border:2px solid var(--bg-tertiary);"></span>
                    </div>
                    <div>
                        <h3 class="modal-title" style="font-size:1.05rem;">Live Support Admin CS</h3>
                        <p style="font-size:0.75rem; color:var(--accent-success); font-weight:500;">● Online • Respon Cepat</p>
                    </div>
                </div>
                <button onclick="document.getElementById('modal-chat').classList.remove('show')" style="background:none; border:none; color:var(--text-muted); font-size:1.5rem; cursor:pointer;">&times;</button>
            </div>
            <div id="chat-messages-container" style="height: 320px; overflow-y: auto; padding: 1rem; background: var(--bg-primary); display:flex; flex-direction:column; gap:0.75rem;">
                <p style="text-align:center; color:var(--text-muted); font-size:0.85rem; padding:2rem;">Memuat percakapan...</p>
            </div>
            <form onsubmit="handleSendChatMessage(event)" style="padding:1rem; background:var(--bg-secondary); border-top:1px solid var(--border-color); display:flex; gap:0.5rem;">
                <input type="text" id="input-chat-message" class="form-input" placeholder="Tulis pesan ke admin..." required style="flex-grow:1;">
                <button type="submit" class="btn" style="width:auto; padding:0.75rem 1.25rem;">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="22" y1="2" x2="11" y2="13"/><polygon points="22 2 15 22 11 13 2 9 22 2"/></svg>
                </button>
            </form>
        </div>
    </div>

    <!-- Modal Tiket Lapor Gangguan -->
    <div id="modal-tiket" class="modal" onclick="closeModalGeneric(event, 'modal-tiket')">
        <div class="modal-content" style="max-width: 600px;" onclick="event.stopPropagation()">
            <div class="modal-header">
                <h3 class="modal-title" style="display:flex; align-items:center; gap:0.5rem;">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14.7 6.3a1 1 0 0 0 0 1.4l1.6 1.6a1 1 0 0 0 1.4 0l3.77-3.77a6 6 0 0 1-7.94 7.94l-6.91 6.91a2.12 2.12 0 0 1-3-3l6.91-6.91a6 6 0 0 1 7.94-7.94l-3.76 3.76z"/></svg>
                    Sistem Tiket Laporan Gangguan
                </h3>
                <button onclick="document.getElementById('modal-tiket').classList.remove('show')" style="background:none; border:none; color:var(--text-muted); font-size:1.5rem; cursor:pointer;">&times;</button>
            </div>
            <form onsubmit="handleSendTiketGangguan(event)" style="margin-bottom:1.5rem; border-bottom:1px solid var(--border-color); padding-bottom:1.25rem;">
                <div class="form-group">
                    <label for="tiket-kategori">Kategori Gangguan</label>
                    <select id="tiket-kategori" class="form-input" required>
                        <option value="Koneksi Lambat">Koneksi Lambat / Lemot</option>
                        <option value="WiFi No Internet">WiFi Terhubung Tapi No Internet</option>
                        <option value="Router Rusak / Mati">Lampu Router Red / Mati Total</option>
                        <option value="Kabel Putus">Kabel Fiber Optik Putus</option>
                        <option value="Lainnya">Lainnya</option>
                    </select>
                </div>
                <div class="form-group">
                    <label for="tiket-deskripsi">Deskripsi Laporan</label>
                    <textarea id="tiket-deskripsi" class="form-input" rows="3" placeholder="Jelaskan secara detail kendala yang dialami..." required></textarea>
                </div>
                <button type="submit" class="btn">Buat Tiket Laporan Baru</button>
            </form>
            <h4 style="font-size:0.95rem; font-weight:600; margin-bottom:0.75rem; color:var(--text-main);">Riwayat Tiket Laporan Anda</h4>
            <div id="modal-tiket-body" style="max-height: 250px; overflow-y: auto; display:flex; flex-direction:column; gap:0.75rem;">
                <p style="text-align:center; color:var(--text-muted); padding:1rem;">Memuat daftar tiket...</p>
            </div>
            <div style="margin-top: 1.25rem; text-align: right;">
                <button class="btn btn-secondary" onclick="document.getElementById('modal-tiket').classList.remove('show')" style="width:auto;">Tutup</button>
            </div>
        </div>
    </div>

    <div id="modal-otp" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h3 class="modal-title" style="color: var(--accent-primary); display: flex; align-items: center; gap: 0.5rem;">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
                    Verifikasi Kode OTP
                </h3>
            </div>
            <div style="margin-top: 1rem; margin-bottom: 1.5rem;">
                <p style="font-size: 0.9rem; margin-bottom: 1rem; color: var(--text-main);">
                    Registrasi berhasil! Kami telah mensimulasikan pengiriman kode OTP 6-digit ke WhatsApp / Email Anda (<span id="otp-phone-display" style="font-weight: 600; color: var(--accent-primary);"></span>).
                </p>
                <div style="background: rgba(99, 102, 241, 0.1); border: 1px dashed rgba(99, 102, 241, 0.3); padding: 0.75rem; border-radius: 0.5rem; margin-bottom: 1.25rem; font-size: 0.85rem; text-align: center;">
                    <strong>Untuk Pengujian / Simulasi:</strong><br>
                    Kode OTP Anda adalah: <span id="otp-code-debug" style="font-size: 1.25rem; font-weight: 700; color: var(--accent-secondary); letter-spacing: 0.1em; display: inline-block; margin-top: 0.25rem;">------</span>
                </div>
                <div class="form-group">
                    <label for="input-otp">Masukkan 6 Digit Kode OTP</label>
                    <input type="text" id="input-otp" class="form-input" placeholder="Contoh: 123456" maxlength="6" style="text-align: center; font-size: 1.5rem; letter-spacing: 0.3em; font-weight: 700;" required>
                </div>
            </div>
            <div style="display: flex; gap: 0.75rem;">
                <button type="button" class="btn" onclick="submitOtpVerification()" style="flex: 2;">Verifikasi Akun</button>
                <button type="button" class="btn btn-secondary" onclick="resendOtpCode()" style="flex: 1; padding: 0.85rem 0.5rem; font-size: 0.85rem;">Kirim Ulang</button>
            </div>
            <div style="margin-top: 1rem; text-align: center;">
                <button type="button" class="btn btn-secondary" onclick="cancelOtpVerification()" style="border: none; background: none; color: var(--accent-danger); text-decoration: underline; font-size: 0.85rem;">Batal (Hapus Registrasi)</button>
            </div>
        </div>
    </div>

    <footer>
        <p>&copy; 2026 RegistrasiMobile Backend Console. Developed dynamically.</p>
    </footer>

    <!-- Interactive JS Functionality -->
    <script>
        const API_URL = "{{ url('/api') }}";
        let isManualMode = false;
        let listRegistrasi = [];
        
        let activeOtpPhone = "";
        let activeOtpId = null;
        let activeOtpCode = "";
        
        let overviewMap, overviewMarkersGroup;
        let selectionMap, selectionMarker, selectionBoundary;

        document.addEventListener('DOMContentLoaded', () => {
            initMaps();
            loadRegistrasi();
            loadProvinsi();
            loadStats();
        });

        // Initialize Leaflet maps
        function initMaps() {
            const centerIndo = [-0.789275, 113.921327];
            
            // 1. Overview Map
            overviewMap = L.map('overview-map').setView(centerIndo, 5);
            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                maxZoom: 18,
                attribution: '© OpenStreetMap contributors'
            }).addTo(overviewMap);
            overviewMarkersGroup = L.layerGroup().addTo(overviewMap);

            // 2. Selection Map
            selectionMap = L.map('selection-map').setView(centerIndo, 5);
            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                maxZoom: 18,
                attribution: '© OpenStreetMap contributors'
            }).addTo(selectionMap);

            // Click on selection map to set marker & fields
            selectionMap.on('click', function(e) {
                const lat = e.latlng.lat;
                const lon = e.latlng.lng;
                
                document.getElementById('latitude').value = lat.toFixed(6);
                document.getElementById('longitude').value = lon.toFixed(6);

                if (selectionMarker) {
                    selectionMarker.setLatLng(e.latlng);
                } else {
                    selectionMarker = L.marker(e.latlng, { draggable: true }).addTo(selectionMap);
                    selectionMarker.on('dragend', function() {
                        const pos = selectionMarker.getLatLng();
                        document.getElementById('latitude').value = pos.lat.toFixed(6);
                        document.getElementById('longitude').value = pos.lng.toFixed(6);
                    });
                }
            });
        }

        // Get GPS location
        function getCurrentLocation() {
            if (navigator.geolocation) {
                navigator.geolocation.getCurrentPosition(position => {
                    const lat = position.coords.latitude;
                    const lon = position.coords.longitude;
                    selectionMap.setView([lat, lon], 15);
                    
                    if (selectionMarker) {
                        selectionMarker.setLatLng([lat, lon]);
                    } else {
                        selectionMarker = L.marker([lat, lon], { draggable: true }).addTo(selectionMap);
                        selectionMarker.on('dragend', function() {
                            const pos = selectionMarker.getLatLng();
                            document.getElementById('latitude').value = pos.lat.toFixed(6);
                            document.getElementById('longitude').value = pos.lng.toFixed(6);
                        });
                    }
                    document.getElementById('latitude').value = lat.toFixed(6);
                    document.getElementById('longitude').value = lon.toFixed(6);
                }, err => {
                    showNotification('GPS Gagal', 'Gagal mendeteksi lokasi perangkat.', true);
                });
            } else {
                showNotification('GPS Tidak Didukung', 'Browser Anda tidak mendukung deteksi lokasi.', true);
            }
        }

        // Geocode region name using OSM Nominatim and pan map
        let geocodeTimeout;
        function geocodeAndPan(address) {
            clearTimeout(geocodeTimeout);
            geocodeTimeout = setTimeout(async () => {
                try {
                    const res = await fetch(`https://nominatim.openstreetmap.org/search?format=json&polygon_geojson=1&q=${encodeURIComponent(address)}&limit=1`);
                    const data = await res.json();
                    if (data && data.length > 0) {
                        const lat = parseFloat(data[0].lat);
                        const lon = parseFloat(data[0].lon);
                        
                        selectionMap.setView([lat, lon], address.includes('Desa') ? 14 : address.includes('Kecamatan') ? 12 : address.includes('Kabupaten') ? 10 : 8);
                        
                        if (selectionMarker) {
                            selectionMarker.setLatLng([lat, lon]);
                        } else {
                            selectionMarker = L.marker([lat, lon], { draggable: true }).addTo(selectionMap);
                            selectionMarker.on('dragend', function() {
                                const pos = selectionMarker.getLatLng();
                                document.getElementById('latitude').value = pos.lat.toFixed(6);
                                document.getElementById('longitude').value = pos.lng.toFixed(6);
                            });
                        }
                        document.getElementById('latitude').value = lat.toFixed(6);
                        document.getElementById('longitude').value = lon.toFixed(6);

                        // Draw boundary polygon
                        if (selectionBoundary) {
                            selectionMap.removeLayer(selectionBoundary);
                        }
                        if (data[0].geojson) {
                            selectionBoundary = L.geoJSON(data[0].geojson, {
                                style: {
                                    color: '#2196F3',
                                    weight: 3,
                                    fillColor: '#2196F3',
                                    fillOpacity: 0.12
                                }
                            }).addTo(selectionMap);
                        }
                    }
                } catch (e) {
                    console.error("OSM Geocoding failed:", e);
                }
            }, 800);
        }

        // Populate markers to overview map
        function updateOverviewMap(registrasiList) {
            overviewMarkersGroup.clearLayers();
            
            registrasiList.forEach(item => {
                if (item.latitude && item.longitude) {
                    const lat = parseFloat(item.latitude);
                    const lon = parseFloat(item.longitude);
                    
                    let popupContent = `
                        <div style="font-family: var(--font-sans); color: #1e293b; padding: 0.2rem; min-width: 160px; z-index: 999;">
                            <strong style="font-size: 0.95rem; color: var(--accent-primary); display: block; margin-bottom: 0.25rem;">${escapeHtml(item.nama_lengkap)}</strong>
                            <div style="font-size: 0.75rem; color: var(--text-muted); margin-bottom: 0.25rem;">NIK: ${escapeHtml(item.nik)}</div>
                            <div style="font-size: 0.8rem; font-weight: 500; margin-bottom: 0.25rem;">HP: ${escapeHtml(item.nomor_hp)}</div>
                            <div style="font-size: 0.8rem; font-weight: 600; color: #4b5563; margin-top: 0.5rem; border-top: 1px solid #e2e8f0; padding-top: 0.35rem;">
                                ${escapeHtml(item.provinsi_nama || '')}, ${escapeHtml(item.kabupaten_nama || '')}
                            </div>
                            <div style="font-size: 0.75rem; color: #6b7280; font-style: italic; margin-top: 0.15rem;">
                                ${escapeHtml(item.alamat_lengkap)}
                            </div>
                        </div>
                    `;
                    
                    const marker = L.marker([lat, lon]).bindPopup(popupContent);
                    overviewMarkersGroup.addLayer(marker);
                }
            });
        }

        // Zoom map to registration
        function zoomToRegistration(id) {
            const item = listRegistrasi.find(r => r.id === id);
            if (item && item.latitude && item.longitude) {
                const lat = parseFloat(item.latitude);
                const lon = parseFloat(item.longitude);
                
                document.getElementById('overview-map').scrollIntoView({ behavior: 'smooth', block: 'center' });
                overviewMap.setView([lat, lon], 15);
                
                overviewMarkersGroup.eachLayer(marker => {
                    if (marker.getLatLng().lat === lat && marker.getLatLng().lng === lon) {
                        marker.openPopup();
                    }
                });
            } else {
                showNotification('Info', 'Data registrasi ini tidak memiliki koordinat lokasi.', true);
            }
        }

        // Load Stats
        async function loadStats() {
            try {
                // Fetch stats dynamically
                const resProv = await fetch(`${API_URL}/wilayah/provinsi`);
                const dataProv = await resProv.json();
                document.getElementById('stat-provinsi').textContent = dataProv.data ? dataProv.data.length : 34;

                // Set sample counts for styling/reference
                document.getElementById('stat-kabupaten').textContent = '101';
                document.getElementById('stat-kecamatan').textContent = '66';
            } catch (err) {
                console.error(err);
            }
        }

        // Show toast
        function showNotification(title, message, isError = false) {
            const toast = document.getElementById('toast-notify');
            const toastTitle = document.getElementById('toast-title');
            const toastDesc = document.getElementById('toast-desc');

            toastTitle.textContent = title;
            toastDesc.textContent = message;

            if (isError) {
                toast.style.borderLeftColor = 'var(--accent-danger)';
                toast.querySelector('svg').style.stroke = 'var(--accent-danger)';
            } else {
                toast.style.borderLeftColor = 'var(--accent-success)';
                toast.querySelector('svg').style.stroke = 'var(--accent-success)';
            }

            toast.classList.add('show');
            setTimeout(() => {
                toast.classList.remove('show');
            }, 3000);
        }

        // Toggle manual / dropdown address mode
        function toggleAddressInputMode(checked) {
            isManualMode = checked;
            const dropdownWrapper = document.getElementById('wrapper-dropdown-alamat');
            const manualWrapper = document.getElementById('wrapper-manual-alamat');

            if (checked) {
                dropdownWrapper.style.display = 'none';
                manualWrapper.style.display = 'block';
                // Remove required status from dropdown fields to let manual submit
                document.getElementById('select-provinsi').required = false;
            } else {
                dropdownWrapper.style.display = 'block';
                manualWrapper.style.display = 'none';
                document.getElementById('select-provinsi').required = true;
            }
        }

        // Load all registrations
        async function loadRegistrasi() {
            try {
                const response = await fetch(`${API_URL}/registrasi`);
                const result = await response.json();

                if (result.status) {
                    listRegistrasi = result.data;
                    document.getElementById('stat-registrasi').textContent = listRegistrasi.length;
                    renderTable(listRegistrasi);
                    updateOverviewMap(listRegistrasi);
                }
            } catch (error) {
                console.error('Gagal mengambil data registrasi:', error);
                showNotification('Error', 'Gagal memuat data dari server', true);
            }
        }

        // Render data into table
        function renderTable(data) {
            const tbody = document.getElementById('table-body');
            tbody.innerHTML = '';

            if (data.length === 0) {
                tbody.innerHTML = `
                    <tr>
                        <td colspan="5" style="text-align: center; color: var(--text-muted); padding: 2rem;">
                            Belum ada data registrasi. Silakan daftarkan lewat form simulator atau Android Studio.
                        </td>
                    </tr>
                `;
                return;
            }

            data.forEach(item => {
                // Formatting region display
                let regionStr = '-';
                if (item.provinsi_nama) {
                    regionStr = `${item.provinsi_nama}`;
                    if (item.kabupaten_nama) regionStr += `, ${item.kabupaten_nama}`;
                    if (item.kecamatan_nama) regionStr += `, ${item.kecamatan_nama}`;
                    if (item.kelurahan_nama) regionStr += `, ${item.kelurahan_nama}`;
                    if (item.kode_pos) regionStr += ` (${item.kode_pos})`;
                }

                const tr = document.createElement('tr');
                tr.innerHTML = `
                    <td>
                        <div class="text-bold">${escapeHtml(item.nama_lengkap)}</div>
                        <div style="font-size: 0.8rem; color: var(--text-muted); display: flex; align-items: center; gap: 0.5rem; margin-top: 0.25rem;">
                            <span>${escapeHtml(item.nik)}</span>
                            <span class="badge ${item.is_verified ? 'badge-success' : 'badge-warning'}">${item.is_verified ? 'Verified' : 'Unverified'}</span>
                        </div>
                    </td>
                    <td>${escapeHtml(item.nomor_hp)}</td>
                    <td><span class="badge badge-info">${escapeHtml(regionStr)}</span></td>
                    <td style="max-width: 250px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">
                        ${escapeHtml(item.alamat_lengkap)}
                    </td>
                    <td>
                        <div class="action-btns">
                            <button class="icon-btn" onclick="zoomToRegistration(${item.id})" title="Lihat di Peta" style="color: var(--accent-primary); border-color: rgba(99, 102, 241, 0.2);">
                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
                            </button>
                            <button class="icon-btn" onclick="showDetail(${item.id})" title="Detail">
                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="12" y1="16" x2="12" y2="12"/><line x1="12" y1="8" x2="12.01" y2="8"/></svg>
                            </button>
                            <button class="icon-btn" onclick="deleteRegistrasi(${item.id})" title="Hapus">
                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="3 6 5 6 21 6"/><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/><line x1="10" y1="11" x2="10" y2="17"/><line x1="14" y1="11" x2="14" y2="17"/></svg>
                            </button>
                        </div>
                    </td>
                `;
                tbody.appendChild(tr);
            });
        }

        // Live NIK check
        let nikTimeout;
        function verifyNIK(nik) {
            clearTimeout(nikTimeout);
            const feedback = document.getElementById('nik-check-feedback');

            if (nik.length < 16) {
                feedback.style.display = 'none';
                return;
            }

            feedback.style.display = 'flex';
            feedback.innerHTML = `<span class="nik-checking">Checking database...</span>`;

            nikTimeout = setTimeout(async () => {
                try {
                    const response = await fetch(`${API_URL}/registrasi/nik/${nik}`);
                    const result = await response.json();

                    if (result.terdaftar) {
                        feedback.innerHTML = `<span class="nik-invalid">⚠️ NIK ini sudah terdaftar!</span>`;
                    } else {
                        feedback.innerHTML = `<span class="nik-valid">✓ NIK aman / belum terdaftar</span>`;
                    }
                } catch (error) {
                    feedback.style.display = 'none';
                }
            }, 500);
        }

        // Load Provinsi
        async function loadProvinsi() {
            try {
                const response = await fetch(`${API_URL}/wilayah/provinsi`);
                const result = await response.json();
                const select = document.getElementById('select-provinsi');

                if (result.status) {
                    result.data.forEach(p => {
                        const opt = document.createElement('option');
                        opt.value = p.id;
                        opt.textContent = p.nama;
                        select.appendChild(opt);
                    });
                }
            } catch (err) {
                console.error('Gagal mengambil data provinsi:', err);
            }
        }

        let listKelurahan = []; // untuk pencarian kode pos lokal

        // Load Kabupaten based on Provinsi
        async function loadKabupaten(provinsiId) {
            const selectKab = document.getElementById('select-kabupaten');
            const selectKec = document.getElementById('select-kecamatan');
            const selectKel = document.getElementById('select-kelurahan');
            const inputKodePos = document.getElementById('input-kodepos');

            selectKab.innerHTML = '<option value="">-- Pilih Kabupaten --</option>';
            selectKab.disabled = true;
            selectKec.innerHTML = '<option value="">-- Pilih Kecamatan --</option>';
            selectKec.disabled = true;
            selectKel.innerHTML = '<option value="">-- Pilih Kelurahan --</option>';
            selectKel.disabled = true;
            inputKodePos.value = '';

            if (!provinsiId) return;

            // Pan map to province
            const selectProv = document.getElementById('select-provinsi');
            const provNama = selectProv.options[selectProv.selectedIndex].text;
            geocodeAndPan("Provinsi " + provNama);

            try {
                const response = await fetch(`${API_URL}/wilayah/kabupaten/${provinsiId}`);
                const result = await response.json();

                if (result.status) {
                    result.data.forEach(k => {
                        const opt = document.createElement('option');
                        opt.value = k.id;
                        opt.textContent = k.nama;
                        selectKab.appendChild(opt);
                    });
                    selectKab.disabled = false;
                }
            } catch (err) {
                console.error(err);
            }
        }

        // Load Kecamatan based on Kabupaten
        async function loadKecamatan(kabupatenId) {
            const selectKec = document.getElementById('select-kecamatan');
            const selectKel = document.getElementById('select-kelurahan');
            const inputKodePos = document.getElementById('input-kodepos');

            selectKec.innerHTML = '<option value="">-- Pilih Kecamatan --</option>';
            selectKec.disabled = true;
            selectKel.innerHTML = '<option value="">-- Pilih Kelurahan --</option>';
            selectKel.disabled = true;
            inputKodePos.value = '';

            if (!kabupatenId) return;

            // Pan map to kabupaten
            const selectProv = document.getElementById('select-provinsi');
            const selectKab = document.getElementById('select-kabupaten');
            const provNama = selectProv.options[selectProv.selectedIndex].text;
            const kabNama = selectKab.options[selectKab.selectedIndex].text;
            geocodeAndPan(kabNama + ", " + provNama);

            try {
                const response = await fetch(`${API_URL}/wilayah/kecamatan/${kabupatenId}`);
                const result = await response.json();

                if (result.status) {
                    result.data.forEach(k => {
                        const opt = document.createElement('option');
                        opt.value = k.id;
                        opt.textContent = k.nama;
                        selectKec.appendChild(opt);
                    });
                    selectKec.disabled = false;
                }
            } catch (err) {
                console.error(err);
            }
        }

        // Load Kelurahan based on Kecamatan
        async function loadKelurahan(kecamatanId) {
            const selectKel = document.getElementById('select-kelurahan');
            const inputKodePos = document.getElementById('input-kodepos');

            selectKel.innerHTML = '<option value="">-- Pilih Kelurahan --</option>';
            selectKel.disabled = true;
            inputKodePos.value = '';
            listKelurahan = [];

            if (!kecamatanId) return;

            // Pan map to kecamatan
            const selectProv = document.getElementById('select-provinsi');
            const selectKab = document.getElementById('select-kabupaten');
            const selectKec = document.getElementById('select-kecamatan');
            const provNama = selectProv.options[selectProv.selectedIndex].text;
            const kabNama = selectKab.options[selectKab.selectedIndex].text;
            const kecNama = selectKec.options[selectKec.selectedIndex].text;
            geocodeAndPan("Kecamatan " + kecNama + ", " + kabNama + ", " + provNama);

            try {
                const response = await fetch(`${API_URL}/wilayah/kelurahan/${kecamatanId}`);
                const result = await response.json();

                if (result.status) {
                    listKelurahan = result.data;
                    result.data.forEach(k => {
                        const opt = document.createElement('option');
                        opt.value = k.id;
                        opt.textContent = k.nama;
                        selectKel.appendChild(opt);
                    });
                    selectKel.disabled = false;
                }
            } catch (err) {
                console.error(err);
            }
        }

        // Ketika Kelurahan dipilih, isi Kode Pos secara otomatis
        function onKelurahanSelected(kelurahanId) {
            const inputKodePos = document.getElementById('input-kodepos');
            inputKodePos.value = '';

            if (!kelurahanId) return;

            const selectedKel = listKelurahan.find(k => k.id == kelurahanId);
            if (selectedKel) {
                if (selectedKel.kode_pos) inputKodePos.value = selectedKel.kode_pos;
                
                // Pan map to kelurahan/desa
                const selectProv = document.getElementById('select-provinsi');
                const selectKab = document.getElementById('select-kabupaten');
                const selectKec = document.getElementById('select-kecamatan');
                const provNama = selectProv.options[selectProv.selectedIndex].text;
                const kabNama = selectKab.options[selectKab.selectedIndex].text;
                const kecNama = selectKec.options[selectKec.selectedIndex].text;
                geocodeAndPan("Desa " + selectedKel.nama + ", Kecamatan " + kecNama + ", " + kabNama + ", " + provNama);
            }
        }

        // Handle form submission (API POST simulator)
        async function handleFormSubmit(event) {
            event.preventDefault();

            // Prepare payload
            const payload = {
                nama_lengkap: document.getElementById('nama_lengkap').value,
                nik: document.getElementById('nik').value,
                nomor_hp: document.getElementById('nomor_hp').value,
                password: document.getElementById('password').value,
                alamat_lengkap: document.getElementById('alamat_lengkap').value,
                latitude: document.getElementById('latitude').value,
                longitude: document.getElementById('longitude').value
            };

            if (isManualMode) {
                payload.provinsi_nama = document.getElementById('manual-provinsi').value;
                payload.kabupaten_nama = document.getElementById('manual-kabupaten').value;
                payload.kecamatan_nama = document.getElementById('manual-kecamatan').value;
                payload.kelurahan_nama = document.getElementById('manual-kelurahan').value;
                payload.kode_pos = document.getElementById('manual-kodepos').value;
            } else {
                payload.provinsi_id = document.getElementById('select-provinsi').value;
                payload.kabupaten_id = document.getElementById('select-kabupaten').value;
                payload.kecamatan_id = document.getElementById('select-kecamatan').value;
                payload.kelurahan_id = document.getElementById('select-kelurahan').value;
                payload.kode_pos = document.getElementById('input-kodepos').value;
            }

            try {
                const response = await fetch(`${API_URL}/registrasi`, {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify(payload)
                });

                const result = await response.json();

                if (result.status) {
                    showNotification('OTP Terkirim', 'Silakan verifikasi kode OTP Anda.');
                    // Open OTP Modal and store registration info
                    activeOtpPhone = payload.nomor_hp;
                    activeOtpId = result.data.id;
                    activeOtpCode = result.otp_code;
                    
                    document.getElementById('otp-phone-display').textContent = payload.nomor_hp;
                    document.getElementById('otp-code-debug').textContent = result.otp_code;
                    document.getElementById('input-otp').value = '';
                    
                    document.getElementById('modal-otp').classList.add('show');
                } else {
                    let errMsg = result.message || 'Registrasi gagal.';
                    if (result.errors) {
                        errMsg = Object.values(result.errors).flat().join('\n');
                    }
                    showNotification('Gagal', errMsg, true);
                }
            } catch (error) {
                console.error(error);
                showNotification('Error', 'Terjadi kesalahan koneksi.', true);
            }
        }

        // Show Detail Modal
        function showDetail(id) {
            const item = listRegistrasi.find(r => r.id === id);
            if (!item) return;

            const modalBody = document.getElementById('modal-body');
            modalBody.innerHTML = `
                <div class="detail-row">
                    <span class="detail-label">Status Verifikasi</span>
                    <span class="detail-value">
                        <span class="badge ${item.is_verified ? 'badge-success' : 'badge-warning'}">
                            ${item.is_verified ? 'Akun Terverifikasi (Aktif)' : 'Belum Diverifikasi'}
                        </span>
                    </span>
                </div>
                <div class="detail-row">
                    <span class="detail-label">Nama Lengkap</span>
                    <span class="detail-value">${escapeHtml(item.nama_lengkap)}</span>
                </div>
                <div class="detail-row">
                    <span class="detail-label">NIK (Nomor Induk Kependudukan)</span>
                    <span class="detail-value">${escapeHtml(item.nik)}</span>
                </div>
                <div class="detail-row">
                    <span class="detail-label">Nomor HP</span>
                    <span class="detail-value">${escapeHtml(item.nomor_hp)}</span>
                </div>
                <div class="detail-row">
                    <span class="detail-label">Provinsi</span>
                    <span class="detail-value">${escapeHtml(item.provinsi_nama || '-')}</span>
                </div>
                <div class="detail-row">
                    <span class="detail-label">Kabupaten / Kota</span>
                    <span class="detail-value">${escapeHtml(item.kabupaten_nama || '-')}</span>
                </div>
                <div class="detail-row">
                    <span class="detail-label">Kecamatan</span>
                    <span class="detail-value">${escapeHtml(item.kecamatan_nama || '-')}</span>
                </div>
                <div class="detail-row">
                    <span class="detail-label">Kelurahan / Desa</span>
                    <span class="detail-value">${escapeHtml(item.kelurahan_nama || '-')}</span>
                </div>
                <div class="detail-row">
                    <span class="detail-label">Kode Pos</span>
                    <span class="detail-value">${escapeHtml(item.kode_pos || '-')}</span>
                </div>
                <div class="detail-row" style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                    <div>
                        <span class="detail-label">Latitude</span>
                        <span class="detail-value">${escapeHtml(item.latitude || '-')}</span>
                    </div>
                    <div>
                        <span class="detail-label">Longitude</span>
                        <span class="detail-value">${escapeHtml(item.longitude || '-')}</span>
                    </div>
                </div>
                <div class="detail-row">
                    <span class="detail-label">Alamat Lengkap</span>
                    <span class="detail-value">${escapeHtml(item.alamat_lengkap)}</span>
                </div>
                <div class="detail-row">
                    <span class="detail-label">Tanggal Daftar</span>
                    <span class="detail-value">${new Date(item.created_at).toLocaleString('id-ID')}</span>
                </div>
            `;

            document.getElementById('modal-detail').classList.add('show');
        }

        // Delete registration
        async function deleteRegistrasi(id) {
            if (!confirm('Apakah Anda yakin ingin menghapus data registrasi ini?')) return;

            try {
                const response = await fetch(`${API_URL}/registrasi/${id}`, {
                    method: 'DELETE'
                });
                const result = await response.json();

                if (result.status) {
                    showNotification('Terhapus', 'Registrasi berhasil dihapus.');
                    loadRegistrasi();
                } else {
                    showNotification('Gagal', 'Gagal menghapus data.', true);
                }
            } catch (error) {
                console.error(error);
                showNotification('Error', 'Kesalahan koneksi saat menghapus.', true);
            }
        }

        // Close modal when clicked outside
        function closeModal(event) {
            if (event.target.id === 'modal-detail') {
                document.getElementById('modal-detail').classList.remove('show');
            }
        }

        function closeOtpModal() {
            document.getElementById('modal-otp').classList.remove('show');
            activeOtpPhone = "";
            activeOtpId = null;
            activeOtpCode = "";
        }

        async function submitOtpVerification() {
            const otpCode = document.getElementById('input-otp').value.trim();
            if (otpCode.length !== 6) {
                showNotification('Validasi', 'Kode OTP harus 6 digit.', true);
                return;
            }

            try {
                const response = await fetch(`${API_URL}/registrasi/verify`, {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({
                        nomor_hp: activeOtpPhone,
                        otp_code: otpCode
                    })
                });

                const result = await response.json();

                if (result.status) {
                    showNotification('Sukses!', 'Akun berhasil diverifikasi!');
                    closeOtpModal();
                    
                    // Reset registration form
                    document.getElementById('form-registrasi').reset();
                    document.getElementById('nik-check-feedback').style.display = 'none';
                    
                    // Reset map marker and inputs
                    if (selectionMarker) {
                        selectionMap.removeLayer(selectionMarker);
                        selectionMarker = null;
                    }
                    document.getElementById('latitude').value = '';
                    document.getElementById('longitude').value = '';
                    selectionMap.setView([-0.789275, 113.921327], 5);

                    // Reset dropdown states
                    document.getElementById('select-kabupaten').disabled = true;
                    document.getElementById('select-kecamatan').disabled = true;
                    document.getElementById('select-kelurahan').disabled = true;
                    document.getElementById('input-kodepos').value = '';

                    if (isManualMode) {
                        document.getElementById('toggle-alamat').click(); // switch back
                    }

                    loadRegistrasi();
                } else {
                    showNotification('Gagal', result.message || 'Verifikasi gagal.', true);
                }
            } catch (error) {
                console.error(error);
                showNotification('Error', 'Kesalahan koneksi saat verifikasi.', true);
            }
        }

        async function resendOtpCode() {
            try {
                const response = await fetch(`${API_URL}/registrasi/resend-otp`, {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({
                        nomor_hp: activeOtpPhone
                    })
                });

                const result = await response.json();

                if (result.status) {
                    showNotification('Sukses!', 'OTP baru berhasil dikirim.');
                    activeOtpCode = result.otp_code;
                    document.getElementById('otp-code-debug').textContent = result.otp_code;
                } else {
                    showNotification('Gagal', result.message || 'Gagal mengirim OTP.', true);
                }
            } catch (error) {
                console.error(error);
                showNotification('Error', 'Kesalahan koneksi saat kirim ulang.', true);
            }
        }

        async function cancelOtpVerification() {
            if (!activeOtpId) return;
            if (confirm('Membatalkan pendaftaran akan menghapus data yang baru dimasukkan. Lanjutkan?')) {
                try {
                    await fetch(`${API_URL}/registrasi/${activeOtpId}`, {
                        method: 'DELETE'
                    });
                    showNotification('Dibatalkan', 'Pendaftaran dibatalkan.', true);
                    closeOtpModal();
                    loadRegistrasi();
                } catch (err) {
                    console.error(err);
                }
            }
        }

        // Helper escape HTML
        function escapeHtml(str) {
            if (!str) return '';
            return str.replace(/&/g, "&amp;")
                      .replace(/</g, "&lt;")
                      .replace(/>/g, "&gt;")
                      .replace(/"/g, "&quot;")
                      .replace(/'/g, "&#039;");
        }

        // ==========================================
        // SIDEBAR TOGGLE & NAV NAVIGATION
        // ==========================================
        function toggleSidebar(show) {
            const overlay = document.getElementById('sidebar-overlay');
            const drawer = document.getElementById('sidebar-drawer');
            if (show) {
                overlay.classList.add('active');
                drawer.classList.active ? drawer.classList.remove('active') : drawer.classList.add('active');
                fetchUnreadNotifBadge();
            } else {
                overlay.classList.remove('active');
                drawer.classList.remove('active');
            }
        }

        function scrollToSection(id) {
            const el = document.getElementById(id);
            if (el) el.scrollIntoView({ behavior: 'smooth' });
        }

        function closeModalGeneric(event, modalId) {
            if (event.target.id === modalId) {
                document.getElementById(modalId).classList.remove('show');
            }
        }

        // Fetch unread count for badge
        async function fetchUnreadNotifBadge() {
            try {
                const res = await fetch(`${API_URL}/notifikasi`);
                const json = await res.json();
                if (json.status && json.data) {
                    const count = json.data.unread_count || 0;
                    const headerBadge = document.getElementById('header-badge-count');
                    const sidebarBadge = document.getElementById('sidebar-badge-count');
                    
                    if (count > 0) {
                        headerBadge.textContent = count;
                        headerBadge.style.display = 'inline-block';
                        sidebarBadge.textContent = count;
                        sidebarBadge.style.display = 'inline-block';
                    } else {
                        headerBadge.style.display = 'none';
                        sidebarBadge.style.display = 'none';
                    }
                }
            } catch (err) {
                console.error(err);
            }
        }

        // ==========================================
        // FITUR 1: DAFTAR NOTIFIKASI
        // ==========================================
        async function openModalNotifikasi() {
            const modal = document.getElementById('modal-notifikasi');
            modal.classList.add('show');
            const body = document.getElementById('modal-notifikasi-body');
            body.innerHTML = `<p style="text-align:center; color:var(--text-muted); padding:2rem;">Memuat notifikasi...</p>`;

            try {
                const res = await fetch(`${API_URL}/notifikasi`);
                const json = await res.json();

                if (json.status && json.data) {
                    document.getElementById('notif-unread-text').textContent = `${json.data.unread_count || 0} belum dibaca`;
                    const list = json.data.list.data || json.data.list || [];

                    if (list.length === 0) {
                        body.innerHTML = `<p style="text-align:center; color:var(--text-muted); padding:2rem;">Belum ada notifikasi.</p>`;
                        return;
                    }

                    body.innerHTML = list.map(item => `
                        <div style="background:${item.is_read ? 'rgba(255,255,255,0.02)' : 'rgba(99,102,241,0.08)'}; border:1px solid ${item.is_read ? 'var(--border-color)' : 'rgba(99,102,241,0.3)'}; border-radius:0.5rem; padding:0.85rem 1rem; display:flex; gap:0.75rem; justify-content:space-between; align-items:flex-start;">
                            <div>
                                <div style="font-weight:600; font-size:0.9rem; color:var(--text-main); margin-bottom:0.2rem; display:flex; align-items:center; gap:0.5rem;">
                                    ${!item.is_read ? '<span style="width:8px; height:8px; border-radius:50%; background:var(--accent-secondary); display:inline-block;"></span>' : ''}
                                    ${escapeHtml(item.judul)}
                                </div>
                                <p style="font-size:0.8rem; color:var(--text-muted); line-height:1.4;">${escapeHtml(item.pesan)}</p>
                                <span style="font-size:0.7rem; color:var(--text-muted); display:inline-block; margin-top:0.4rem;">${new Date(item.created_at).toLocaleString('id-ID')}</span>
                            </div>
                            ${!item.is_read ? `<button onclick="markNotificationRead(${item.id})" class="btn btn-secondary" style="width:auto; padding:0.25rem 0.5rem; font-size:0.75rem;">Dibaca</button>` : ''}
                        </div>
                    `).join('');
                }
            } catch (err) {
                console.error(err);
                body.innerHTML = `<p style="text-align:center; color:var(--accent-danger); padding:2rem;">Gagal memuat notifikasi.</p>`;
            }
        }

        async function markNotificationRead(id) {
            try {
                await fetch(`${API_URL}/notifikasi/${id}/read`, { method: 'POST' });
                openModalNotifikasi();
                fetchUnreadNotifBadge();
            } catch (err) {
                console.error(err);
            }
        }

        async function markAllNotificationsAsRead() {
            try {
                await fetch(`${API_URL}/notifikasi/read-all`, { method: 'POST' });
                openModalNotifikasi();
                fetchUnreadNotifBadge();
                showNotification('Sukses', 'Semua notifikasi ditandai telah dibaca.');
            } catch (err) {
                console.error(err);
            }
        }

        // ==========================================
        // FITUR 2: KATALOG & UPGRADE PAKET
        // ==========================================
        async function openModalUpgradePaket() {
            const modal = document.getElementById('modal-paket');
            modal.classList.add('show');
            const body = document.getElementById('modal-paket-body');
            body.innerHTML = `<p style="text-align:center; color:var(--text-muted); padding:2rem;">Memuat daftar paket internet...</p>`;

            try {
                const res = await fetch(`${API_URL}/paket-wifi`);
                const json = await res.json();

                if (json.status && json.data) {
                    const list = json.data;
                    body.innerHTML = list.map(item => `
                        <div style="background:var(--bg-primary); border:1px solid var(--border-color); border-radius:0.75rem; padding:1.25rem; margin-bottom:1rem; display:flex; flex-direction:column; gap:0.75rem; position:relative; overflow:hidden;">
                            ${item.kecepatan_mbps >= 100 ? '<div style="position:absolute; top:12px; right:-30px; transform:rotate(45deg); background:var(--accent-secondary); color:white; font-size:0.65rem; font-weight:700; padding:0.2rem 2.5rem; text-transform:uppercase;">REKOMENDASI</div>' : ''}
                            <div style="display:flex; justify-content:space-between; align-items:flex-start;">
                                <div>
                                    <h4 style="font-family:var(--font-display); font-size:1.15rem; font-weight:700; color:var(--text-main);">${escapeHtml(item.nama_paket)}</h4>
                                    <p style="font-size:0.8rem; color:var(--text-muted); margin-top:0.15rem;">Bandwidth Speeds up to ${item.kecepatan_mbps} Mbps</p>
                                </div>
                                <div style="text-align:right; margin-right: item.kecepatan_mbps>=100 ? 1.5rem : 0;">
                                    <div style="font-size:1.25rem; font-weight:700; color:var(--accent-primary);">${item.harga_formatted}</div>
                                    <span style="font-size:0.75rem; color:var(--text-muted);">/ bulan</span>
                                </div>
                            </div>
                            <div style="font-size:0.85rem; color:var(--text-muted); border-top:1px dashed var(--border-color); border-bottom:1px dashed var(--border-color); padding:0.5rem 0;">
                                🚀 Kecepatan: <strong>${item.kecepatan_formatted}</strong> • 📊 FUP: <strong>${item.fup_label}</strong><br>
                                <span>${escapeHtml(item.deskripsi || 'Cocok untuk streaming 4K & gaming tanpa lag.')}</span>
                            </div>
                            <button onclick="handleUpgradePaket(${item.id}, '${escapeHtml(item.nama_paket)}')" class="btn" style="width:100%; margin-top:0.25rem; background: linear-gradient(135deg, var(--accent-primary) 0%, var(--accent-secondary) 100%);">
                                Pilih & Upgrade Paket Ini
                            </button>
                        </div>
                    `).join('');
                }
            } catch (err) {
                console.error(err);
                body.innerHTML = `<p style="text-align:center; color:var(--accent-danger); padding:2rem;">Gagal memuat paket internet.</p>`;
            }
        }

        async function handleUpgradePaket(paketId, namaPaket) {
            if (!confirm(`Apakah Anda yakin ingin melakukan upgrade ke ${namaPaket}?`)) return;

            try {
                const res = await fetch(`${API_URL}/paket-wifi/upgrade`, {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ paket_wifi_id: paketId })
                });

                const json = await res.json();
                if (json.status) {
                    showNotification('Sukses Upgrade!', json.message);
                    document.getElementById('modal-paket').classList.remove('show');
                    fetchUnreadNotifBadge();
                } else {
                    showNotification('Gagal Upgrade', json.message || 'Proses gagal.', true);
                }
            } catch (err) {
                console.error(err);
                showNotification('Error', 'Kesalahan koneksi saat upgrade.', true);
            }
        }

        // ==========================================
        // FITUR TIKET LAPORAN GANGGUAN
        // ==========================================
        async function openModalTiketGangguan() {
            const modal = document.getElementById('modal-tiket');
            modal.classList.add('show');
            loadTiketGangguanList();
        }

        async function loadTiketGangguanList() {
            const body = document.getElementById('modal-tiket-body');
            body.innerHTML = `<p style="text-align:center; color:var(--text-muted); padding:1rem;">Memuat riwayat tiket...</p>`;

            try {
                const res = await fetch(`${API_URL}/tiket`);
                const json = await res.json();

                if (json.status && json.data) {
                    const list = json.data.data || json.data || [];

                    if (list.length === 0) {
                        body.innerHTML = `<p style="text-align:center; color:var(--text-muted); padding:1rem;">Belum ada tiket laporan gangguan.</p>`;
                        return;
                    }

                    body.innerHTML = list.map(item => `
                        <div style="background:var(--bg-primary); border:1px solid var(--border-color); border-radius:0.5rem; padding:0.85rem; display:flex; justify-content:space-between; align-items:flex-start;">
                            <div>
                                <div style="font-weight:700; font-size:0.85rem; color:var(--accent-primary); display:flex; align-items:center; gap:0.5rem;">
                                    ${escapeHtml(item.nomor_tiket)}
                                    <span class="badge ${item.status === 'open' ? 'badge-warning' : (item.status === 'selesai' ? 'badge-success' : 'badge-info')}">${item.status.toUpperCase()}</span>
                                </div>
                                <div style="font-size:0.8rem; font-weight:600; color:var(--text-main); margin-top:0.2rem;">${escapeHtml(item.kategori)}</div>
                                <p style="font-size:0.78rem; color:var(--text-muted); margin-top:0.15rem;">${escapeHtml(item.deskripsi)}</p>
                            </div>
                            <span style="font-size:0.7rem; color:var(--text-muted);">${new Date(item.created_at).toLocaleDateString('id-ID')}</span>
                        </div>
                    `).join('');
                }
            } catch (err) {
                console.error(err);
                body.innerHTML = `<p style="text-align:center; color:var(--accent-danger); padding:1rem;">Gagal memuat tiket.</p>`;
            }
        }

        async function handleSendTiketGangguan(event) {
            event.preventDefault();
            const kategori = document.getElementById('tiket-kategori').value;
            const deskripsi = document.getElementById('tiket-deskripsi').value.trim();

            if (!deskripsi) return;

            try {
                const res = await fetch(`${API_URL}/tiket`, {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ kategori, deskripsi })
                });

                const json = await res.json();
                if (json.status) {
                    showNotification('Tiket Dibuat!', `Nomor Tiket Anda: ${json.data.nomor_tiket}`);
                    document.getElementById('tiket-deskripsi').value = '';
                    loadTiketGangguanList();
                    fetchUnreadNotifBadge();
                } else {
                    showNotification('Gagal Lapor', json.message || 'Gagal membuat tiket.', true);
                }
            } catch (err) {
                console.error(err);
                showNotification('Error', 'Kesalahan koneksi saat membuat tiket.', true);
            }
        }

        // ==========================================
        // FITUR 3: SEMUA PENGUMUMAN & DETAIL
        // ==========================================
        async function openModalPengumuman() {
            const modal = document.getElementById('modal-pengumuman');
            modal.classList.add('show');
            const body = document.getElementById('modal-pengumuman-body');
            body.innerHTML = `<p style="text-align:center; color:var(--text-muted); padding:2rem;">Memuat pengumuman...</p>`;

            try {
                const res = await fetch(`${API_URL}/pengumuman`);
                const json = await res.json();

                if (json.status && json.data) {
                    const list = json.data.data || json.data || [];

                    if (list.length === 0) {
                        body.innerHTML = `<p style="text-align:center; color:var(--text-muted); padding:2rem;">Belum ada pengumuman.</p>`;
                        return;
                    }

                    body.innerHTML = list.map(item => `
                        <div style="background:var(--bg-primary); border:1px solid var(--border-color); border-radius:0.75rem; padding:1.25rem; display:flex; flex-direction:column; gap:0.5rem;">
                            ${item.gambar_url ? `<img src="${item.gambar_url}" alt="Banner" style="width:100%; height:140px; object-fit:cover; border-radius:0.5rem; margin-bottom:0.5rem;">` : ''}
                            <div style="display:flex; justify-content:space-between; align-items:center;">
                                <span class="badge ${item.tipe === 'maintenance' ? 'badge-warning' : (item.tipe === 'promo' ? 'badge-success' : 'badge-info')}">${item.tipe.toUpperCase()}</span>
                                <span style="font-size:0.75rem; color:var(--text-muted);">${new Date(item.created_at).toLocaleDateString('id-ID')}</span>
                            </div>
                            <h4 style="font-family:var(--font-display); font-size:1.1rem; font-weight:700; color:var(--text-main); margin-top:0.25rem;">${escapeHtml(item.judul)}</h4>
                            <p style="font-size:0.85rem; color:var(--text-muted); line-height:1.5;">${escapeHtml(item.isi)}</p>
                        </div>
                    `).join('');
                }
            } catch (err) {
                console.error(err);
                body.innerHTML = `<p style="text-align:center; color:var(--accent-danger); padding:2rem;">Gagal memuat pengumuman.</p>`;
            }
        }

        // ==========================================
        // FITUR 4: CHAT CS ADMIN REAL-TIME
        // ==========================================
        let chatInterval = null;

        async function openModalChat() {
            const modal = document.getElementById('modal-chat');
            modal.classList.add('show');
            loadChatMessages();

            // Auto polling setiap 3 detik untuk real-time chat
            if (chatInterval) clearInterval(chatInterval);
            chatInterval = setInterval(loadChatMessages, 3000);
        }

        async function loadChatMessages() {
            const container = document.getElementById('chat-messages-container');

            try {
                const res = await fetch(`${API_URL}/chat`);
                const json = await res.json();

                if (json.status && json.data) {
                    const list = json.data;

                    if (list.length === 0) {
                        container.innerHTML = `<p style="text-align:center; color:var(--text-muted); font-size:0.85rem; padding:2rem;">Halo! Ada yang bisa kami bantu seputar layanan WiFi Anda?</p>`;
                        return;
                    }

                    container.innerHTML = list.map(msg => {
                        const isUser = msg.pengirim === 'user';
                        return `
                            <div style="align-self: ${isUser ? 'flex-end' : 'flex-start'}; max-width: 80%;">
                                <div style="background: ${isUser ? 'linear-gradient(135deg, var(--accent-primary) 0%, var(--accent-primary-hover) 100%)' : 'var(--bg-tertiary)'}; color: var(--text-main); border: 1px solid ${isUser ? 'transparent' : 'var(--border-color)'}; padding: 0.65rem 0.9rem; border-radius: ${isUser ? '12px 12px 2px 12px' : '12px 12px 12px 2px'}; font-size: 0.88rem; line-height: 1.4; box-shadow: 0 2px 8px rgba(0,0,0,0.2);">
                                    ${escapeHtml(msg.pesan)}
                                </div>
                                <div style="font-size: 0.68rem; color: var(--text-muted); margin-top: 0.2rem; text-align: ${isUser ? 'right' : 'left'}; px-1">
                                    ${new Date(msg.created_at).toLocaleTimeString([], {hour: '2-digit', minute:'2-digit'})}
                                </div>
                            </div>
                        `;
                    }).join('');

                    container.scrollTop = container.scrollHeight;
                }
            } catch (err) {
                console.error(err);
            }
        }

        async function handleSendChatMessage(event) {
            event.preventDefault();
            const input = document.getElementById('input-chat-message');
            const pesan = input.value.trim();
            if (!pesan) return;

            input.value = '';

            try {
                const res = await fetch(`${API_URL}/chat`, {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ pesan: pesan })
                });

                const json = await res.json();
                if (json.status) {
                    loadChatMessages();
                } else {
                    showNotification('Gagal Kirim', json.message || 'Pesan gagal dikirim.', true);
                }
            } catch (err) {
                console.error(err);
            }
        }

        // Clear chat polling on modal close
        document.addEventListener('click', (e) => {
            const modalChat = document.getElementById('modal-chat');
            if (modalChat && !modalChat.classList.contains('show') && chatInterval) {
                clearInterval(chatInterval);
                chatInterval = null;
            }
        });

        // Initialize badge check on page load
        document.addEventListener('DOMContentLoaded', () => {
            fetchUnreadNotifBadge();
        });

    </script>
</body>
</html>
