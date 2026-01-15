<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Dashboard')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            background: #1a1d2e;
            font-family: 'Inter', 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            color: #fff;
        }
        
        /* Sidebar Styling */
        .sidebar {
            background: #252a3e;
            min-height: 100vh;
            padding: 25px 20px;
            position: fixed;
            width: 220px;
            left: 0;
            top: 0;
            border-right: 1px solid #343a50;
            transition: transform 0.3s ease, width 0.3s ease;
            z-index: 1000;
        }
        
        .sidebar.collapsed {
            transform: translateX(-220px);
        }
        
        .sidebar-header {
            color: #fff;
            font-size: 1.2rem;
            font-weight: 600;
            margin-bottom: 30px;
            padding-left: 5px;
        }
        
        .sidebar .nav {
            flex-direction: column;
            gap: 12px;
        }
        
        .sidebar .nav-link {
            color: #8b92a8 !important;
            padding: 12px 20px;
            border-radius: 8px;
            border: 1px solid #3a4055;
            background: transparent;
            text-align: center;
            font-size: 0.95rem;
            font-weight: 500;
            transition: all 0.3s ease;
        }
        
        .sidebar .nav-link:hover {
            background: #343a50;
            color: white !important;
            border-color: #4a5070;
        }
        
        .sidebar .nav-link.active {
            background: #5865f2;
            color: white !important;
            border-color: #5865f2;
        }
        
        /* Navbar Styling */
        .top-navbar {
            background: #1a1d2e;
            padding: 15px 30px;
            margin-left: 220px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            border-bottom: 1px solid #343a50;
            transition: margin-left 0.3s ease;
        }
        
        .top-navbar.expanded {
            margin-left: 0;
        }
        
        .navbar-left {
            display: flex;
            align-items: center;
            gap: 20px;
        }
        
        .hamburger-menu {
            color: #fff;
            font-size: 1.3rem;
            cursor: pointer;
            padding: 5px;
        }
        
        .brand-logo {
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .panda-icon {
            width: 50px;
            height: 40px;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .panda-icon img {
            width: 50px;
            height: auto;
            object-fit: contain;
        }
        
        .brand-name {
            font-size: 1.4rem;
            font-weight: 700;
            color: #fff;
            letter-spacing: 0.5px;
        }
        
        .search-box {
            display: flex;
            align-items: center;
            background: transparent;
            border: 1px solid #4a5070;
            border-radius: 8px;
            padding: 8px 15px;
            margin-left: 20px;
        }
        
        .search-box i {
            color: #8b92a8;
            margin-right: 10px;
        }
        
        .search-box input {
            background: transparent;
            border: none;
            color: #fff;
            outline: none;
            width: 150px;
            font-size: 0.9rem;
        }
        
        .search-box input::placeholder {
            color: #6b7280;
        }
        
        .navbar-right {
            display: flex;
            align-items: center;
            gap: 15px;
        }
        
        .user-avatar {
            width: 40px;
            height: 40px;
            background: #6b7280;
            border-radius: 50%;
        }
        
        .user-greeting {
            color: #fff;
            font-size: 0.95rem;
        }
        
        /* Main Content */
        .main-content {
            margin-left: 220px;
            padding: 25px 30px;
            min-height: calc(100vh - 70px);
            transition: margin-left 0.3s ease;
        }
        
        .main-content.expanded {
            margin-left: 0;
        }
        
        /* Cards Styling */
        .card {
            background: #252a3e;
            border: 1px solid #343a50;
            border-radius: 12px;
            color: white;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
        }
        
        /* Stats Card Styling - Updated to match design */
        .stats-card {
            background: #252a3e;
            border: 1px solid #343a50;
        }
        
        .stats-card .card-body {
            padding: 20px 25px;
            display: flex;
            align-items: center;
            gap: 15px;
        }
        
        .stats-icon {
            width: 50px;
            height: 50px;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .stats-icon svg {
            width: 40px;
            height: 40px;
            stroke: #8b92a8;
            fill: none;
        }
        
        .stats-info {
            flex: 1;
        }
        
        .stats-label {
            font-size: 0.85rem;
            color: #8b92a8;
            margin-bottom: 5px;
        }
        
        .stats-value {
            font-size: 2rem;
            font-weight: 700;
            color: #fff;
        }
        
        /* Chart Container */
        .chart-container {
            position: relative;
            height: 200px;
            margin-top: 10px;
        }
        
        .chart-container-large {
            position: relative;
            height: 300px;
            margin-top: 10px;
        }
        
        /* Form Elements */
        .form-control, .form-select {
            background: #3a3f6e;
            border: 1px solid #4a4f7e;
            color: white;
        }
        
        .form-control::placeholder {
            color: #8a8daa;
        }
        
        .form-control:focus, .form-select:focus {
            background: #3a3f6e;
            border-color: #667eea;
            color: white;
            box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
        }
        
        /* Table Styling */
        .table {
            color: #b0b3d9;
        }
        
        .table thead {
            border-bottom: 2px solid #3a3f6e;
        }
        
        .table th {
            color: white;
            font-weight: 600;
        }
        
        .table td {
            border-color: #3a3f6e;
            padding: 12px;
        }
        
        .table tbody tr:hover {
            background: rgba(102, 126, 234, 0.1);
        }
        
        @yield('styles')
    </style>
</head>
<body>
    <!-- Sidebar -->
    <nav class="sidebar">
        <div class="sidebar-header">Admin Site</div>
        <div class="nav flex-column">
            <a class="nav-link {{ request()->is('/') || request()->is('admin/dashboard') ? 'active' : '' }}" href="/">
                Dashboard
            </a>
            <a class="nav-link {{ request()->is('admin/jurnal*') ? 'active' : '' }}" href="/admin/jurnal">
                Jurnal
            </a>
            <a class="nav-link {{ request()->is('admin/report*') ? 'active' : '' }}" href="/admin/report">
                Report
            </a>
        </div>
    </nav>

    <!-- Top Navbar -->
    <div class="top-navbar">
        <div class="navbar-left">
            <div class="hamburger-menu">
                <i class="fas fa-bars"></i>
            </div>
            <div class="brand-logo">
                <div class="panda-icon">
                    <img src="/images/sleepy-panda-logo.png" alt="Sleepy Panda" style="width: 50px; height: auto;">
                </div>
                <span class="brand-name">Sleepy Panda</span>
            </div>
            <div class="search-box">
                <i class="fas fa-search"></i>
                <input type="text" placeholder="Search">
            </div>
        </div>
        <div class="navbar-right">
            <div class="user-avatar"></div>
            <span class="user-greeting">Halo, Anthony</span>
        </div>
    </div>

    <!-- Main Content -->
    <main class="main-content">
        @yield('content')
    </main>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/3.9.1/chart.min.js"></script>
    
    <script>
        // Sidebar Toggle Functionality
        document.addEventListener('DOMContentLoaded', function() {
            const hamburgerMenu = document.querySelector('.hamburger-menu');
            const sidebar = document.querySelector('.sidebar');
            const topNavbar = document.querySelector('.top-navbar');
            const mainContent = document.querySelector('.main-content');
            
            hamburgerMenu.addEventListener('click', function() {
                sidebar.classList.toggle('collapsed');
                topNavbar.classList.toggle('expanded');
                mainContent.classList.toggle('expanded');
            });
        });
    </script>
    
    @stack('scripts')
</body>
</html>
