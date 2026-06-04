<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title')</title>
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        body {
            /* Latar belakang penuh warna bertema krem hangat/aesthetic mirip Gambar 2 */
            background-color: #fcf6e8;
            background-image: radial-gradient(#eadabe 1px, transparent 1px);
            background-size: 20px 20px;
        }

        /* SIDEBAR (Bergaya Ilustrasi Penuh Warna) */
        .sidebar {
            width: 280px;
            height: 100vh;
            position: fixed;
            left: 0;
            top: 0;
            overflow-y: auto;
            background: linear-gradient(180deg, #1d4ed8, #3b82f6);
            color: white;
            border-right: 4px solid #1e1e1e;
            transition: .4s;
            z-index: 100;
        }

        .logo {
            text-align: center;
            padding: 25px 20px;
            border-bottom: 3px solid #1e1e1e;
            background: #2563eb;
        }

        .logo-icon {
            width: 70px;
            height: 70px;
            margin: auto;
            border-radius: 16px;
            background: #facc15;
            color: #1e1e1e;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 35px;
            border: 3px solid #1e1e1e;
        }

        .logo h2 {
            margin-top: 12px;
            font-size: 22px;
            font-weight: 800;
            color: #ffffff;
            text-shadow: 2px 2px 0px #1e1e1e;
        }

        .logo p {
            font-size: 12px;
            color: #fef08a;
            font-weight: bold;
        }

        /* USER CARD SIDEBAR */
        .user-card {
            margin: 15px;
            padding: 12px;
            text-align: center;
            background: #1e3a8a;
            border-radius: 16px;
            border: 3px solid #1e1e1e;
        }

        .user-card h4 {
            color: #ffffff;
            font-size: 15px;
        }

        .user-role {
            display: inline-block;
            margin-top: 6px;
            background: #facc15;
            color: #1e1e1e;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: bold;
            border: 2px solid #1e1e1e;
        }

        /* MENU SIDEBAR */
        .menu {
            padding: 10px;
        }

        .menu a {
            display: flex;
            align-items: center;
            color: white;
            text-decoration: none;
            padding: 12px 15px;
            margin-bottom: 6px;
            border-radius: 12px;
            font-weight: 600;
            transition: .2s;
            border: 2px solid transparent;
        }

        .menu a:hover {
            background: #facc15;
            color: #1e1e1e;
            border: 2px solid #1e1e1e;
            transform: scale(1.02);
        }

        .menu i {
            width: 30px;
            font-size: 18px;
        }

        /* TOPBAR (Biru Bold Halus) */
        .topbar {
            margin-left: 280px;
            height: 75px;
            background: #38bdf8;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0 30px;
            border-bottom: 4px solid #1e1e1e;
            transition: .4s;
        }

        .page-title {
            font-size: 26px;
            font-weight: 900;
            color: #1e1e1e;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .admin-box {
            background: #facc15;
            padding: 8px 16px;
            border-radius: 12px;
            border: 3px solid #1e1e1e;
            text-align: right;
            line-height: 1.2;
        }

        .admin-box strong {
            color: #1e1e1e;
            font-size: 14px;
        }

        .admin-box small {
            color: #4b5563;
            font-weight: bold;
        }

        /* AREA KONTEN UTAMA */
        .content {
            margin-left: 280px;
            padding: 30px;
            min-height: calc(100vh - 75px);
            transition: .4s;
        }

        /* WELCOME CARD (Persis Model Gambar 2) */
        .welcome-card {
            background: #e0e7ff;
            border: 4px solid #1e1e1e;
            border-radius: 20px;
            padding: 20px 25px;
            display: flex;
            align-items: center;
            gap: 20px;
            margin-bottom: 25px;
            box-shadow: 5px 5px 0px #1e1e1e;
        }

        .welcome-icon, .welcome-compass {
            font-size: 35px;
        }

        .welcome-text {
            flex: 1;
        }

        .welcome-text h2 {
            font-size: 22px;
            color: #1e1e1e;
            font-weight: 800;
        }

        .welcome-text p {
            font-size: 14px;
            color: #4b5563;
            margin-top: 3px;
            font-weight: 500;
        }

        /* GRID UNTUK 5 KOTAK UTAMA */
        .dashboard-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }

        /* DESIGN KOTAK STATISTIK / LINK (Mirip Gambar 2) */
        .stat-box {
            text-decoration: none; /* Hilangkan garis bawah link */
            display: flex;
            align-items: center;
            padding: 20px;
            border-radius: 16px;
            border: 4px solid #1e1e1e;
            box-shadow: 5px 5px 0px #1e1e1e;
            transition: transform 0.2s, box-shadow 0.2s;
            cursor: pointer;
        }

        .stat-box:hover {
            transform: translate(-2px, -2px);
            box-shadow: 7px 7px 0px #1e1e1e;
        }

        .stat-icon-wrapper {
            width: 65px;
            height: 65px;
            border-radius: 14px;
            border: 3px solid #1e1e1e;
            background: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 28px;
            color: #1e1e1e;
            margin-right: 20px;
        }

        .stat-info h3 {
            font-size: 18px;
            font-weight: 800;
            color: #1e1e1e;
        }

        .stat-info p {
            font-size: 14px;
            font-weight: 600;
            color: #2d3748;
            margin-top: 4px;
        }

        /* PEWARNAAN TIAP KOTAK (Penuh Warna & Cerah) */
        .bg-box-user { background-color: #0ea5e9; }       /* Biru Cerah */
        .bg-box-alat { background-color: #ec4899; }       /* Pink Magenta */
        .bg-box-pinjam { background-color: #f59e0b; }     /* Kuning Jingga */
        .bg-box-kembali { background-color: #10b981; }    /* Hijau Daun */
        .bg-box-log { background-color: #a855f7; }        /* Ungu Terang */

        /* DEKORASI WORKFLOW ALUR DI BAWAH */
        .workflow-section {
            background: #fef08a;
            border: 4px solid #1e1e1e;
            border-radius: 20px;
            padding: 20px;
            text-align: center;
            box-shadow: 5px 5px 0px #1e1e1e;
        }

        .workflow-section h4 {
            font-weight: 900;
            font-size: 16px;
            color: #1e1e1e;
            margin-bottom: 15px;
            letter-spacing: 1px;
        }

        .workflow-gallery {
            display: flex;
            justify-content: space-around;
            flex-wrap: wrap;
            gap: 15px;
        }

        .workflow-item {
            background: white;
            border: 3px solid #1e1e1e;
            padding: 10px 15px;
            border-radius: 12px;
            font-size: 24px;
            min-width: 110px;
        }

        .workflow-item p {
            font-size: 12px;
            font-weight: bold;
            color: #1e1e1e;
            margin-top: 5px;
        }

        /* BUTTON TOGGLE SIDEBAR */
        .toggle-btn {
            border: 3px solid #1e1e1e;
            background: #facc15;
            color: #1e1e1e;
            width: 40px;
            height: 40px;
            border-radius: 10px;
            cursor: pointer;
            font-size: 16px;
        }

        /* STATE HIDE / FULL ANIMATION */
        .sidebar.hide { left: -280px; }
        .topbar.full { margin-left: 0; }
        .content.full { margin-left: 0; }

        /* RESPONSIVE LAYOUT */
        @media(max-width: 768px){
            .sidebar { width: 100%; position: relative; height: auto; border-right: none; border-bottom: 4px solid #1e1e1e; }
            .sidebar.hide { left: 0; }
            .topbar { margin-left: 0; }
            .content { margin-left: 0; }
        }
    </style>
</head>
<body>

<div class="sidebar">
    <div class="logo">
        <div class="logo-icon">
            <i class="fas fa-toolbox"></i>
        </div>
        <h2>Peminjaman Alat</h2>
        <p>Sistem Inventaris Sekolah</p>
    </div>

    <div class="user-card">
        <h4>{{ auth()->user()->nama }}</h4>
        <span class="user-role">
            {{ strtoupper(auth()->user()->role) }}
        </span>
    </div>

    <div class="menu">
        {{-- SEKSI ADMIN --}}
        @if(auth()->user()->role == 'admin')
            <a href="/admin/dashboard"><i class="fas fa-chart-pie"></i> Dashboard</a>
            <a href="/admin/users"><i class="fas fa-users"></i> Data User</a>
            <a href="/admin/kategori"><i class="fas fa-tags"></i> Kategori</a>
            <a href="/admin/alats"><i class="fas fa-toolbox"></i> Data Alat</a>
            <a href="/admin/peminjamans"><i class="fas fa-file-signature"></i> Peminjaman</a>
            <a href="/admin/pengembalian"><i class="fas fa-rotate-left"></i> Pengembalian</a>
            <a href="/admin/laporan"><i class="fas fa-file-pdf"></i> Laporan</a>
            <a href="/admin/log-activity"><i class="fas fa-clock-rotate-left"></i> Log Activity</a>

        {{-- SEKSI PETUGAS --}}
        @elseif(auth()->user()->role == 'petugas')
            <a href="/petugas/dashboard"><i class="fas fa-chart-pie"></i> Dashboard</a>
            <a href="/petugas/peminjaman"><i class="fas fa-file-signature"></i> Data Peminjaman</a>
            <a href="/petugas/pengembalian"><i class="fas fa-rotate-left"></i> Pengembalian</a>

        {{-- SEKSI PEMINJAM --}}
        @elseif(auth()->user()->role == 'peminjam')
            <a href="/peminjam/dashboard"><i class="fas fa-home"></i> Dashboard</a>
            <a href="/peminjam/alat"><i class="fas fa-toolbox"></i> Daftar Alat</a>
            <a href="/peminjam/peminjaman"><i class="fas fa-hand-holding"></i> Peminjaman Saya</a>
            <a href="/peminjam/riwayat"><i class="fas fa-clock"></i> Riwayat Saya</a>
        @endif

        <a href="/logout"><i class="fas fa-right-from-bracket"></i> Logout</a>
    </div>
</div>

<div class="topbar">
    <div style="display:flex;align-items:center;gap:20px;">
        <button id="toggleSidebar" class="toggle-btn">
            <i class="fas fa-bars"></i>
        </button>
        <div class="page-title">
            @yield('title')
        </div>
    </div>

    <div class="admin-box">
        <strong>{{ auth()->user()->nama }}</strong>
        <br>
        <small>{{ strtoupper(auth()->user()->role) }}</small>
    </div>
</div>

<div class="content">
    @yield('content')
</div>

<script>
    const btn = document.getElementById('toggleSidebar');
    const sidebar = document.querySelector('.sidebar');
    const topbar = document.querySelector('.topbar');
    const content = document.querySelector('.content');

    btn.addEventListener('click', () => {
        sidebar.classList.toggle('hide');
        topbar.classList.toggle('full');
        content.classList.toggle('full');
    });
</script>

</body>
</html>