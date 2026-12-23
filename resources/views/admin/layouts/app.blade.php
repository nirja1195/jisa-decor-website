<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin Panel') – Jisa Decor</title>
    <link rel="icon" href="{{ asset('assets/images/logo/favicon-32x32.png') }}" sizes="32x32">
    <link rel="stylesheet" href="{{ asset('assets/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/fontawesome-all.min.css') }}">
    <style>
        :root {
            --jisa-orange: #F07800;
            --jisa-orange-dark: #E87500;
            --jisa-brown: #49240F;
            --jisa-brown-deep: #3D1D0B;
            --jisa-bg: #FFF8F1;
            --jisa-card: #FFFCF8;
            --jisa-text: #211A16;
            --jisa-muted: #7A6559;
            --jisa-border: #EBDCCB;
        }

        * { box-sizing: border-box; }

        html, body {
            background: var(--jisa-bg);
            color: var(--jisa-text);
            font-family: 'Segoe UI', system-ui, -apple-system, BlinkMacSystemFont, Roboto, sans-serif;
            overflow-x: hidden;
            min-height: 100vh;
        }

        .admin-wrapper {
            display: flex;
            min-height: 100vh;
            width: 100%;
        }

        /* Fixed Dark Brown Sidebar */
        .admin-sidebar {
            width: 260px;
            background: linear-gradient(180deg, #4D2711 0%, var(--jisa-brown) 55%, var(--jisa-brown-deep) 100%);
            color: #fff;
            position: fixed;
            top: 0;
            left: 0;
            bottom: 0;
            z-index: 1050;
            display: flex;
            flex-direction: column;
            overflow: hidden;
            box-shadow: 4px 0 24px rgba(52, 24, 9, 0.16);
            transition: transform 0.25s ease;
        }

        .admin-sidebar .brand {
            padding: 20px 22px 16px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.08);
            text-align: center;
            position: relative;
            z-index: 2;
        }

        .admin-sidebar .brand img {
            max-width: 185px;
            height: auto;
            display: inline-block;
        }

        .admin-sidebar-nav {
            padding: 16px 14px;
            flex: 1;
            overflow-y: auto;
            position: relative;
            z-index: 2;
        }

        .admin-sidebar-nav::-webkit-scrollbar { width: 4px; }
        .admin-sidebar-nav::-webkit-scrollbar-thumb { background: rgba(255, 255, 255, 0.16); border-radius: 4px; }

        .admin-sidebar .nav-link {
            color: #F7EFE9;
            padding: 11px 16px;
            margin-bottom: 4px;
            border-radius: 999px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            font-size: 14.5px;
            font-weight: 500;
            transition: background 0.2s ease, color 0.2s ease, transform 0.15s ease, box-shadow 0.2s ease;
            text-decoration: none;
        }

        .admin-sidebar .nav-link-inner {
            display: flex;
            align-items: center;
            gap: 13px;
            min-width: 0;
        }

        .admin-sidebar .nav-link-icon {
            width: 20px;
            height: 20px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            color: var(--jisa-orange);
            flex-shrink: 0;
            transition: color 0.2s ease;
        }

        .admin-sidebar .nav-link:hover {
            color: #fff;
            background: rgba(240, 120, 0, 0.16);
            transform: translateX(2px);
        }

        .admin-sidebar .nav-link.active {
            color: #fff;
            font-weight: 600;
            background: linear-gradient(90deg, #F07800 0%, #DF6300 100%);
            box-shadow: 0 6px 16px rgba(240, 120, 0, 0.34);
        }

        .admin-sidebar .nav-link.active .nav-link-icon {
            color: #fff;
        }

        .admin-sidebar .nav-badge {
            background: rgba(240, 120, 0, 0.22);
            color: #FFD1A1;
            font-size: 11px;
            font-weight: 700;
            padding: 2px 8px;
            border-radius: 999px;
            border: 1px solid rgba(240, 120, 0, 0.45);
        }

        .admin-sidebar .nav-link.active .nav-badge {
            background: rgba(255, 255, 255, 0.22);
            color: #fff;
            border-color: rgba(255, 255, 255, 0.35);
        }

        .sidebar-submenu {
            background: rgba(24, 10, 3, 0.28);
            border-radius: 12px;
            margin: 2px 2px 8px;
            padding: 6px 8px;
        }

        .sidebar-sublink {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 8px 14px;
            border-radius: 8px;
            color: #DFCFC3;
            font-size: 13.5px;
            font-weight: 500;
            text-decoration: none;
            transition: background 0.15s ease, color 0.15s ease;
        }

        .sidebar-sublink::before {
            content: "";
            width: 6px;
            height: 6px;
            border-radius: 50%;
            background: rgba(240, 120, 0, 0.7);
            flex-shrink: 0;
        }

        .sidebar-sublink:hover {
            background: rgba(240, 120, 0, 0.15);
            color: #fff;
        }

        .sidebar-sublink.active {
            background: rgba(240, 120, 0, 0.22);
            color: #fff;
            font-weight: 600;
        }

        .sidebar-sublink.active::before {
            background: var(--jisa-orange);
            box-shadow: 0 0 0 3px rgba(240, 120, 0, 0.25);
        }

        .sidebar-section-label {
            color: rgba(255, 224, 198, 0.55);
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            padding: 14px 16px 6px;
        }

        .admin-sidebar-footer {
            padding: 16px 18px 20px;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            position: relative;
            z-index: 2;
        }

        .sidebar-wave-bg {
            position: absolute;
            left: 0;
            right: 0;
            bottom: 0;
            height: 220px;
            pointer-events: none;
            z-index: 1;
            overflow: hidden;
        }

        .btn-sidebar-public {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            width: 100%;
            padding: 9px 14px;
            border-radius: 9px;
            border: 1px solid rgba(255, 255, 255, 0.45);
            background: rgba(255, 255, 255, 0.04);
            color: #fff;
            font-size: 13.5px;
            font-weight: 500;
            text-decoration: none;
            margin-bottom: 10px;
            transition: background 0.2s ease, border-color 0.2s ease;
        }

        .btn-sidebar-public:hover {
            background: rgba(255, 255, 255, 0.12);
            border-color: #fff;
            color: #fff;
        }

        .btn-sidebar-logout {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            width: 100%;
            padding: 10px 14px;
            border-radius: 9px;
            border: none;
            background: linear-gradient(90deg, #F07800 0%, #E87500 100%);
            color: #fff;
            font-size: 14px;
            font-weight: 600;
            box-shadow: 0 5px 14px rgba(240, 120, 0, 0.35);
            transition: filter 0.2s ease, transform 0.15s ease;
        }

        .btn-sidebar-logout:hover {
            filter: brightness(1.06);
            transform: translateY(-1px);
            color: #fff;
        }

        /* Main Area */
        .admin-main {
            flex: 1;
            margin-left: 260px;
            min-width: 0;
            display: flex;
            flex-direction: column;
            position: relative;
            background: var(--jisa-bg);
            min-height: 100vh;
        }

        .admin-topbar {
            background: #FFFDFB;
            padding: 14px 28px;
            border-bottom: 1px solid var(--jisa-border);
            display: flex;
            justify-content: space-between;
            align-items: center;
            position: relative;
            overflow: visible;
            z-index: 20;
            min-height: 66px;
        }

        .topbar-wave-wrap {
            position: absolute;
            top: 0;
            right: 0;
            bottom: 0;
            width: 420px;
            overflow: hidden;
            pointer-events: none;
            z-index: 0;
        }

        .topbar-title-wrap {
            display: flex;
            align-items: center;
            gap: 12px;
            position: relative;
            z-index: 2;
        }

        .topbar-accent-bar {
            width: 4px;
            height: 22px;
            border-radius: 4px;
            background: linear-gradient(180deg, var(--jisa-orange), var(--jisa-orange-dark));
            display: inline-block;
            flex-shrink: 0;
        }

        .topbar-title {
            font-size: 20px;
            font-weight: 700;
            color: var(--jisa-text);
            margin: 0;
            letter-spacing: -0.01em;
        }

        .topbar-user-area {
            position: relative;
            z-index: 2;
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .user-menu-btn {
            background: transparent;
            border: 1px solid transparent;
            border-radius: 999px;
            padding: 6px 10px;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            color: var(--jisa-text);
            font-size: 13.5px;
            cursor: pointer;
            transition: background 0.15s ease, border-color 0.15s ease;
        }

        .user-menu-btn:hover, .user-menu-btn:focus {
            background: rgba(240, 120, 0, 0.08);
            border-color: rgba(240, 120, 0, 0.22);
            outline: none;
        }

        .user-menu-icon {
            width: 26px;
            height: 26px;
            border-radius: 50%;
            background: rgba(240, 120, 0, 0.14);
            color: var(--jisa-orange);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 13px;
        }

        .user-dropdown-menu {
            border: 1px solid var(--jisa-border);
            border-radius: 12px;
            box-shadow: 0 12px 30px rgba(73, 36, 15, 0.12);
            background: #FFFCF8;
            padding: 6px;
            min-width: 220px;
        }

        .user-dropdown-menu .dropdown-item {
            border-radius: 8px;
            font-size: 13.5px;
            padding: 8px 12px;
            color: var(--jisa-text);
        }

        .user-dropdown-menu .dropdown-item:hover {
            background: #FFF1E2;
            color: var(--jisa-brown);
        }

        .admin-content {
            padding: 24px 28px 42px;
            flex: 1;
            position: relative;
            z-index: 2;
        }

        .modal-backdrop { z-index: 1055 !important; }
        .modal { z-index: 1060 !important; }

        .page-bottom-wave {
            position: fixed;
            right: 0;
            bottom: 0;
            width: 390px;
            height: 170px;
            pointer-events: none;
            z-index: 1;
        }

        .btn-jisa {
            background: linear-gradient(90deg, var(--jisa-orange) 0%, var(--jisa-orange-dark) 100%);
            color: #fff;
            border: none;
            font-weight: 600;
            border-radius: 999px;
            box-shadow: 0 4px 14px rgba(240, 120, 0, 0.25);
        }

        .btn-jisa:hover {
            background: var(--jisa-brown);
            color: #fff;
            transform: translateY(-1px);
        }

        /* Unified JISA DECOR Oval / Pill Admin UI System */
        .admin-content .card:not(.stat-card):not(.mp-asset-card) {
            background: var(--jisa-card);
            border: 1px solid var(--jisa-border) !important;
            border-radius: 22px;
            box-shadow: 0 8px 24px rgba(73, 36, 15, 0.05) !important;
            overflow: hidden;
        }

        .admin-content .card:not(.stat-card) .card-header {
            background: #FFFCF8 !important;
            border-bottom: 1px solid var(--jisa-border);
            padding: 14px 20px;
        }

        .admin-content .card:not(.stat-card) .card-footer {
            background: #FFFCF8 !important;
            border-top: 1px solid var(--jisa-border);
            padding: 14px 20px;
        }

        .admin-content .table {
            color: var(--jisa-text);
            margin-bottom: 0;
        }

        .admin-content .table thead th {
            background: #FCEAD6 !important;
            color: var(--jisa-text);
            font-weight: 700;
            font-size: 13px;
            border-bottom: 1px solid var(--jisa-border);
            padding: 13px 16px;
            white-space: nowrap;
        }

        .admin-content .table tbody td {
            padding: 12px 16px;
            border-color: #F4E8DC;
            vertical-align: middle;
        }

        .admin-content .table-hover tbody tr:hover td {
            background-color: #FFF6EC;
        }

        .admin-content .btn:not(.fm-select-btn):not(.fm-select-option):not(.fm-save-btn):not(.btn-close):not(.btn-icon-oval) {
            border-radius: 999px !important;
            font-weight: 600;
            transition: all 0.18s ease;
        }

        .admin-content .btn-outline-primary {
            color: #C85A00;
            border-color: #F07800;
            background: #FFF8F1;
        }

        .admin-content .btn-outline-primary:hover {
            background: linear-gradient(90deg, #F07800 0%, #E87500 100%);
            border-color: #F07800;
            color: #FFFFFF;
        }

        .admin-content .btn-dark {
            background: var(--jisa-brown);
            border-color: var(--jisa-brown);
            color: #FFFFFF;
        }

        .admin-content .btn-dark:hover {
            background: #351909;
            border-color: #351909;
        }

        .admin-content .btn-outline-dark {
            color: var(--jisa-brown);
            border-color: #D7C2AE;
            background: #FFFFFF;
        }

        .admin-content .btn-outline-dark:hover {
            background: var(--jisa-brown);
            border-color: var(--jisa-brown);
            color: #FFFFFF;
        }

        .admin-content .btn-outline-secondary {
            color: #5E4A3E;
            border-color: #DECBB9;
            background: #FFFFFF;
        }

        .admin-content .btn-outline-secondary:hover {
            background: #FFF2E4;
            border-color: #C9AE95;
            color: var(--jisa-brown);
        }

        .admin-content .btn-outline-danger {
            border-color: #F3B8B8;
            background: #FFF9F9;
        }

        .admin-content .btn-outline-danger:hover {
            background: #DC2626;
            border-color: #DC2626;
            color: #FFFFFF;
        }

        .admin-content input.form-control:not([type="checkbox"]):not([type="radio"]):not([type="range"]),
        .admin-content select.form-select {
            border-radius: 999px;
            border: 1px solid #DFD0C1;
            background-color: #FFFFFF;
            padding-left: 16px;
            padding-right: 16px;
            color: var(--jisa-text);
        }

        .admin-content select.form-select {
            padding-right: 34px;
            -webkit-appearance: none;
            -moz-appearance: none;
            appearance: none;
        }

        .admin-content textarea.form-control {
            border-radius: 18px;
            border: 1px solid #DFD0C1;
            background-color: #FFFFFF;
            padding: 12px 16px;
            color: var(--jisa-text);
        }

        .admin-content .input-group .form-control:first-child {
            border-top-left-radius: 999px;
            border-bottom-left-radius: 999px;
        }

        .admin-content .input-group .form-control:last-child,
        .admin-content .input-group .btn:last-child {
            border-top-right-radius: 999px;
            border-bottom-right-radius: 999px;
        }

        .admin-content .form-control:focus,
        .admin-content .form-select:focus {
            border-color: var(--jisa-orange);
            box-shadow: 0 0 0 3px rgba(240, 120, 0, 0.14);
        }

        .admin-content input[type="file"].form-control::file-selector-button {
            border-radius: 999px;
            background: #FFF0DF;
            color: #C85A00;
            border: 1px solid #F2D2B0;
            padding: 4px 14px;
            margin-right: 12px;
            font-weight: 600;
            cursor: pointer;
        }

        .admin-content .form-check-input:checked {
            background-color: var(--jisa-orange);
            border-color: var(--jisa-orange);
        }

        .admin-content .badge {
            border-radius: 999px !important;
            padding: 5px 11px;
            font-weight: 600;
            letter-spacing: 0.01em;
        }

        .admin-content .alert {
            border-radius: 18px;
        }

        .admin-content .pagination {
            gap: 6px;
            margin-bottom: 0;
        }

        .admin-content .pagination .page-link {
            border-radius: 999px !important;
            min-width: 36px;
            height: 36px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-color: var(--jisa-border);
            color: var(--jisa-brown);
            font-weight: 600;
            font-size: 13px;
            padding: 0 12px;
        }

        .admin-content .pagination .page-item.active .page-link {
            background: linear-gradient(90deg, var(--jisa-orange) 0%, var(--jisa-orange-dark) 100%);
            border-color: var(--jisa-orange);
            color: #FFFFFF;
        }

        .modal .modal-content {
            border-radius: 24px !important;
            border: 1px solid var(--jisa-border);
            overflow: hidden;
        }

        .modal .btn {
            border-radius: 999px !important;
        }

        .modal input.form-control,
        .modal select.form-select {
            border-radius: 999px;
            border: 1px solid #DFD0C1;
            padding-left: 16px;
            padding-right: 16px;
        }

        .modal textarea.form-control {
            border-radius: 18px;
            border: 1px solid #DFD0C1;
        }

        .stat-card {
            background: var(--jisa-card);
            border-radius: 16px;
            padding: 20px;
            border: 1px solid var(--jisa-border);
            box-shadow: 0 6px 20px rgba(73, 36, 15, 0.04);
        }

        .stat-card .stat-num {
            font-size: 28px;
            font-weight: 700;
            color: var(--jisa-text);
        }

        .stat-card .stat-label {
            color: var(--jisa-muted);
            font-size: 13.5px;
        }

        .sidebar-backdrop {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(33, 26, 22, 0.45);
            z-index: 1040;
        }

        .sidebar-backdrop.show {
            display: block;
        }

        .mobile-menu-btn {
            border: 1px solid var(--jisa-border);
            background: #FFFCF8;
            color: var(--jisa-brown);
            border-radius: 8px;
            padding: 5px 10px;
        }

        @media (max-width: 991.98px) {
            .admin-sidebar {
                transform: translateX(-100%);
            }
            .admin-sidebar.open {
                transform: translateX(0);
            }
            .admin-main {
                margin-left: 0;
                width: 100%;
                min-width: 0;
            }
            .admin-topbar {
                padding: 12px 14px;
                gap: 10px;
            }
            .topbar-wave-wrap {
                width: 240px;
                opacity: 0.65;
            }
            .topbar-title-wrap {
                min-width: 0;
                flex: 1 1 auto;
                gap: 9px;
            }
            .topbar-title {
                font-size: 17px;
                white-space: nowrap;
                overflow: hidden;
                text-overflow: ellipsis;
            }
            .user-menu-btn {
                padding: 5px 8px;
                font-size: 13px;
            }
            .admin-content {
                padding: 16px 14px 36px;
            }
            .page-bottom-wave {
                width: 200px;
                height: 92px;
                opacity: 0.65;
            }
        }

        @media (max-width: 575.98px) {
            .admin-topbar {
                padding: 10px 12px;
            }
            .topbar-wave-wrap {
                width: 160px;
            }
            .topbar-title {
                font-size: 15.5px;
            }
            .user-menu-btn strong {
                max-width: 105px;
                overflow: hidden;
                text-overflow: ellipsis;
                white-space: nowrap;
                display: inline-block;
                vertical-align: middle;
            }
            .admin-content {
                padding: 14px 12px 30px;
            }
            .admin-content .card-header,
            .admin-content .card-body,
            .admin-content .card-footer {
                padding-left: 14px !important;
                padding-right: 14px !important;
            }
            .admin-content .pagination {
                flex-wrap: wrap;
                justify-content: center;
                gap: 4px;
            }
            .modal-dialog {
                margin: 0.65rem;
            }
        }

        @media (max-width: 479.98px) {
            .user-menu-btn strong {
                display: none !important;
            }
            .topbar-title {
                font-size: 15px;
            }
        }
    </style>
    @stack('styles')
</head>
<body>
<div class="sidebar-backdrop" id="sidebarBackdrop" onclick="toggleAdminSidebar(false)"></div>

<div class="admin-wrapper">
    <aside class="admin-sidebar" id="adminSidebar">
        <div class="brand">
            <a href="{{ route('admin.dashboard') }}">
                <img src="{{ asset('assets/images/logo/footer-logo.png') }}" alt="Jisa Decor – Sainath Wood Furniture">
            </a>
        </div>

        <nav class="admin-sidebar-nav" aria-label="Admin Navigation">
            <a class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}">
                <span class="nav-link-inner">
                    <span class="nav-link-icon">
                        <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 10.5L12 3l9 7.5"/><path d="M5 9.5V20a1 1 0 0 0 1 1h4v-6h4v6h4a1 1 0 0 0 1-1V9.5"/></svg>
                    </span>
                    <span>Dashboard</span>
                </span>
            </a>

            <a class="nav-link {{ request()->routeIs('admin.products.*') ? 'active' : '' }}" href="{{ route('admin.products.index') }}">
                <span class="nav-link-inner">
                    <span class="nav-link-icon">
                        <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 10h18v8a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-8z"/><path d="M8 10V6a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v4"/><path d="M12 10v4"/></svg>
                    </span>
                    <span>Products</span>
                </span>
            </a>
            @if(request()->routeIs('admin.products.*'))
                <div class="sidebar-submenu">
                    <a class="sidebar-sublink {{ request()->routeIs('admin.products.index') ? 'active' : '' }}" href="{{ route('admin.products.index') }}">
                        All Products
                    </a>
                    <a class="sidebar-sublink {{ request()->routeIs('admin.products.create') ? 'active' : '' }}" href="{{ route('admin.products.create') }}">
                        Add New Product
                    </a>
                </div>
            @endif

            <a class="nav-link {{ request()->routeIs('admin.categories.*') ? 'active' : '' }}" href="{{ route('admin.categories.index') }}">
                <span class="nav-link-inner">
                    <span class="nav-link-icon">
                        <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polygon points="12 3 2 8 12 13 22 8 12 3"/><polyline points="2 12.5 12 17.5 22 12.5"/><polyline points="2 17 12 22 22 17"/></svg>
                    </span>
                    <span>Categories</span>
                </span>
            </a>
            @if(request()->routeIs('admin.categories.*'))
                <div class="sidebar-submenu">
                    <a class="sidebar-sublink {{ request()->routeIs('admin.categories.index') ? 'active' : '' }}" href="{{ route('admin.categories.index') }}">
                        All Categories
                    </a>
                    <a class="sidebar-sublink {{ request()->routeIs('admin.categories.create') ? 'active' : '' }}" href="{{ route('admin.categories.create') }}">
                        Add New Category
                    </a>
                </div>
            @endif

            <a class="nav-link {{ request()->routeIs('admin.banners.*') ? 'active' : '' }}" href="{{ route('admin.banners.index') }}">
                <span class="nav-link-inner">
                    <span class="nav-link-icon">
                        <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="16" rx="2"/><circle cx="8.5" cy="9.5" r="1.5"/><path d="M21 16l-5-5-4 4-2-2-7 7"/></svg>
                    </span>
                    <span>Home Banners</span>
                </span>
            </a>

            <a class="nav-link {{ request()->routeIs('admin.dealers.*') ? 'active' : '' }}" href="{{ route('admin.dealers.index') }}">
                <span class="nav-link-inner">
                    <span class="nav-link-icon">
                        <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 9l1.5-4.5h15L21 9"/><path d="M3 9a2 2 0 0 0 4 0 2 2 0 0 0 4 0 2 2 0 0 0 4 0 2 2 0 0 0 4 0"/><path d="M5 11v9h14v-9"/><path d="M10 20v-5h4v5"/></svg>
                    </span>
                    <span>Dealers</span>
                </span>
            </a>

            <a class="nav-link {{ request()->routeIs('admin.enquiries.*') ? 'active' : '' }}" href="{{ route('admin.enquiries.index') }}">
                <span class="nav-link-inner">
                    <span class="nav-link-icon">
                        <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="M3 7l9 6 9-6"/></svg>
                    </span>
                    <span>Enquiries</span>
                </span>
                @if(($adminEnquiryReminderStats['pending_count'] ?? 0) > 0)
                    <span class="nav-badge">{{ $adminEnquiryReminderStats['pending_count'] }}</span>
                @endif
            </a>

            <a class="nav-link {{ request()->routeIs('admin.subscribers.*') ? 'active' : '' }}" href="{{ route('admin.subscribers.index') }}">
                <span class="nav-link-inner">
                    <span class="nav-link-icon">
                        <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="3"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a3 3 0 0 1 0 5.75"/></svg>
                    </span>
                    <span>Subscribers</span>
                </span>
            </a>

            <a class="nav-link {{ request()->routeIs('admin.catalogues.*') ? 'active' : '' }}" href="{{ route('admin.catalogues.index') }}">
                <span class="nav-link-inner">
                    <span class="nav-link-icon">
                        <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M2 5a2 2 0 0 1 2-2h6a2 2 0 0 1 2 2v14a2 2 0 0 0-2-2H4a2 2 0 0 0-2 2V5z"/><path d="M22 5a2 2 0 0 0-2-2h-6a2 2 0 0 0-2 2v14a2 2 0 0 1 2-2h6a2 2 0 0 1 2 2V5z"/></svg>
                    </span>
                    <span>Catalogues</span>
                </span>
            </a>

            <div class="sidebar-section-label">Website CMS</div>

            <a class="nav-link {{ request()->routeIs('admin.festivals.*') ? 'active' : '' }}" href="{{ route('admin.festivals.index') }}">
                <span class="nav-link-inner">
                    <span class="nav-link-icon">
                        <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="18" height="18" rx="4"/><polygon points="12 7.5 13.45 10.45 16.7 10.92 14.35 13.21 14.9 16.45 12 14.92 9.1 16.45 9.65 13.21 7.3 10.92 10.55 10.45 12 7.5"/></svg>
                    </span>
                    <span>Festival Animation</span>
                </span>
            </a>

            <a class="nav-link {{ request()->routeIs('admin.signature-collections.*') ? 'active' : '' }}" href="{{ route('admin.signature-collections.index') }}">
                <span class="nav-link-inner">
                    <span class="nav-link-icon">
                        <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>
                    </span>
                    <span>Signature Collection</span>
                </span>
            </a>

            <a class="nav-link {{ request()->routeIs('admin.cms.pages.*') ? 'active' : '' }}" href="{{ route('admin.cms.pages.index') }}">
                <span class="nav-link-inner">
                    <span class="nav-link-icon">
                        <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/></svg>
                    </span>
                    <span>Pages &amp; Content</span>
                </span>
            </a>

            <a class="nav-link {{ request()->routeIs('admin.cms.media.*') ? 'active' : '' }}" href="{{ route('admin.cms.media.index') }}">
                <span class="nav-link-inner">
                    <span class="nav-link-icon">
                        <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="18" height="18" rx="2"/><circle cx="8.5" cy="8.5" r="1.5"/><path d="m21 15-5-5L5 21"/></svg>
                    </span>
                    <span>Media Library</span>
                </span>
            </a>

            <a class="nav-link {{ request()->routeIs('admin.cms.testimonials.*') ? 'active' : '' }}" href="{{ route('admin.cms.testimonials.index') }}">
                <span class="nav-link-inner">
                    <span class="nav-link-icon">
                        <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/><polygon points="12 6.8 13.15 9.15 15.75 9.52 13.87 11.35 14.32 13.93 12 12.71 9.68 13.93 10.13 11.35 8.25 9.52 10.85 9.15 12 6.8"/></svg>
                    </span>
                    <span>Customer Reviews</span>
                </span>
            </a>
            @if(request()->routeIs('admin.cms.testimonials.*'))
                <div class="sidebar-submenu">
                    <a class="sidebar-sublink {{ request()->routeIs('admin.cms.testimonials.index') ? 'active' : '' }}" href="{{ route('admin.cms.testimonials.index') }}">
                        All Reviews
                    </a>
                    <a class="sidebar-sublink {{ request()->routeIs('admin.cms.testimonials.create') ? 'active' : '' }}" href="{{ route('admin.cms.testimonials.create') }}">
                        Add New Review
                    </a>
                </div>
            @endif

            <a class="nav-link {{ request()->routeIs('admin.cms.settings.*') ? 'active' : '' }}" href="{{ route('admin.cms.settings.edit') }}">
                <span class="nav-link-inner">
                    <span class="nav-link-icon">
                        <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="3"/><path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 1 1-2.83 2.83l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 1 1-4 0v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 1 1-2.83-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 1 1 0-4h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 1 1 2.83-2.83l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 1 1 4 0v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 1 1 2.83 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 1 1 0 4h-.09a1.65 1.65 0 0 0-1.51 1z"/></svg>
                    </span>
                    <span>Site Settings</span>
                </span>
            </a>
        </nav>

        <!-- Decorative Wave at Bottom of Sidebar -->
        <div class="sidebar-wave-bg" aria-hidden="true">
            <svg viewBox="0 0 260 220" width="100%" height="100%" preserveAspectRatio="none">
                <path d="M0,42 C70,58 145,125 260,155 L260,220 L0,220 Z" fill="rgba(240, 120, 0, 0.14)"/>
                <path d="M0,96 C88,90 165,162 260,188 L260,220 L0,220 Z" fill="rgba(240, 120, 0, 0.10)"/>
            </svg>
        </div>

        <div class="admin-sidebar-footer">
            <a href="{{ route('home') }}" target="_blank" class="btn-sidebar-public">
                <i class="fa-solid fa-arrow-up-right-from-square"></i>
                <span>View Public Site</span>
            </a>
            <form action="{{ route('admin.logout') }}" method="post">
                @csrf
                <button type="submit" class="btn-sidebar-logout">
                    <i class="fa-solid fa-right-from-bracket"></i>
                    <span>Logout</span>
                </button>
            </form>
        </div>
    </aside>

    <div class="admin-main">
        <header class="admin-topbar">
            <!-- Subtle Decorative Header Wave -->
            <div class="topbar-wave-wrap" aria-hidden="true">
                <svg viewBox="0 0 420 72" width="100%" height="100%" preserveAspectRatio="none">
                    <path d="M80,72 C175,65 235,12 335,0 L420,0 L420,72 Z" fill="rgba(240, 120, 0, 0.12)"/>
                    <path d="M165,72 C245,58 295,18 390,0 L420,0 L420,72 Z" fill="rgba(240, 120, 0, 0.09)"/>
                </svg>
            </div>

            <div class="topbar-title-wrap">
                <button class="mobile-menu-btn d-lg-none" type="button" onclick="toggleAdminSidebar()" aria-label="Toggle Menu">
                    <i class="fa-solid fa-bars"></i>
                </button>
                <span class="topbar-accent-bar"></span>
                <h5 class="topbar-title">@yield('page_title', 'Dashboard')</h5>
            </div>

            <div class="topbar-user-area">
                <div class="dropdown">
                    <button class="user-menu-btn" type="button" id="adminUserDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                        <span class="user-menu-icon">
                            <i class="fa-solid fa-user"></i>
                        </span>
                        <span class="d-none d-sm-inline text-muted">Signed in as</span>
                        <strong class="text-dark">{{ auth()->user()->name ?? 'Jisa Decor Admin' }}</strong>
                        <i class="fa-solid fa-chevron-down small text-muted ms-1"></i>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end user-dropdown-menu" aria-labelledby="adminUserDropdown">
                        <li>
                            <a class="dropdown-item d-flex align-items-center justify-content-between" href="{{ route('admin.enquiries.index', ['reminder' => 'pending']) }}">
                                <span><i class="fa-solid fa-bell text-warning me-2"></i>Pending Enquiries</span>
                                @if(($adminEnquiryReminderStats['pending_count'] ?? 0) > 0)
                                    <span class="badge bg-warning text-dark rounded-pill">{{ $adminEnquiryReminderStats['pending_count'] }}</span>
                                @else
                                    <span class="badge bg-light text-muted border rounded-pill">0</span>
                                @endif
                            </a>
                        </li>
                        <li>
                            <a class="dropdown-item" href="{{ route('home') }}" target="_blank">
                                <i class="fa-solid fa-arrow-up-right-from-square me-2 text-muted"></i>View Public Site
                            </a>
                        </li>
                        <li><hr class="dropdown-divider my-1"></li>
                        <li>
                            <form action="{{ route('admin.logout') }}" method="post">
                                @csrf
                                <button type="submit" class="dropdown-item text-danger fw-semibold">
                                    <i class="fa-solid fa-right-from-bracket me-2"></i>Logout
                                </button>
                            </form>
                        </li>
                    </ul>
                </div>
            </div>
        </header>

        <main class="admin-content">
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif
            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show">
                    {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif
            @if($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach($errors->all() as $err)
                            <li>{{ $err }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @yield('content')
        </main>

        <!-- Bottom-Right Page Decorative Wave -->
        <div class="page-bottom-wave" aria-hidden="true">
            <svg viewBox="0 0 390 170" width="100%" height="100%" preserveAspectRatio="none">
                <path d="M55,170 C150,152 215,92 295,62 C335,48 368,26 390,0 L390,170 Z" fill="rgba(240, 120, 0, 0.18)"/>
                <path d="M115,170 C190,145 235,95 315,78 C348,71 372,58 390,42 L390,170 Z" fill="#F07800"/>
                <path d="M160,170 C235,148 280,108 390,118 L390,170 Z" fill="#F7941D"/>
            </svg>
        </div>
    </div>
</div>

<script src="{{ asset('assets/js/bootstrap.bundle.min.js') }}"></script>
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
                    if (window.innerWidth < 992) {
                        toggleAdminSidebar(false);
                    }
                });
            });
        }
    });

    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') {
            toggleAdminSidebar(false);
        }
    });

    document.addEventListener('show.bs.modal', function (e) {
        if (e.target && e.target.parentElement !== document.body) {
            document.body.appendChild(e.target);
        }
    });
</script>
@stack('scripts')
</body>
</html>
