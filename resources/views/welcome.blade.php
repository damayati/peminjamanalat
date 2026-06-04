<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Peminjaman Alat Sekolah</title>
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.css">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            scroll-behavior: smooth;
        }

        body {
            background-color: #fcf6e8;
            background-image: radial-gradient(#eadabe 1px, transparent 1px);
            background-size: 20px 20px;
            color: #1e1e1e;
            overflow-x: hidden;
        }

        /* NAVBAR */
        .landing-navbar {
            background: #1d4ed8;
            padding: 18px 60px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 4px solid #1e1e1e;
            position: sticky;
            top: 0;
            z-index: 1000;
        }

        .landing-navbar .logo {
            color: white;
            font-size: 24px;
            font-weight: 800;
            text-shadow: 2px 2px 0px #1e1e1e;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .landing-nav-links {
            display: flex;
            align-items: center;
        }

        .landing-navbar a {
            color: white;
            text-decoration: none;
            margin-left: 25px;
            font-weight: 700;
            transition: 0.2s;
        }

        .landing-navbar a:hover {
            color: #facc15;
        }

        .btn-login {
            background: #facc15;
            color: #1e1e1e !important;
            padding: 10px 22px;
            border-radius: 12px;
            border: 3px solid #1e1e1e;
            box-shadow: 3px 3px 0px #1e1e1e;
            transition: 0.2s !important;
        }

        .btn-login:hover {
            transform: translate(-2px, -2px);
            box-shadow: 5px 5px 0px #1e1e1e;
        }

        /* HERO SECTION */
        .hero {
            background: linear-gradient(135deg, #3b82f6, #1d4ed8);
            min-height: 550px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 60px;
            color: white;
            border-bottom: 4px solid #1e1e1e;
            position: relative;
        }

        .hero-text {
            width: 50%;
        }

        .hero-text h1 {
            font-size: 52px;
            line-height: 1.1;
            margin-bottom: 20px;
            font-weight: 900;
            text-shadow: 3px 3px 0px #1e1e1e;
        }

        .hero-text p {
            font-size: 18px;
            line-height: 1.6;
            color: #e0e7ff;
            font-weight: 500;
        }

        .hero-btn {
            margin-top: 30px;
            display: inline-block;
            background: #facc15;
            color: #1e1e1e;
            padding: 15px 35px;
            border-radius: 16px;
            text-decoration: none;
            font-weight: 800;
            font-size: 18px;
            border: 3px solid #1e1e1e;
            box-shadow: 4px 4px 0px #1e1e1e;
            transition: 0.2s;
        }

        .hero-btn:hover {
            transform: translate(-2px, -2px);
            box-shadow: 6px 6px 0px #1e1e1e;
            background: #fde047;
        }

        .hero-image {
            width: 45%;
            display: flex;
            justify-content: center;
        }

        .hero-image img {
            width: 100%;
            max-width: 450px;
            height: 350px;
            object-fit: cover;
            border-radius: 24px;
            border: 5px solid #1e1e1e;
            box-shadow: 8px 8px 0px #1e1e1e;
        }

        /* SECTION ALAT & FITUR */
        .section {
            padding: 80px 60px;
        }

        .section-title {
            text-align: center;
            font-size: 38px;
            font-weight: 900;
            margin-bottom: 50px;
            color: #1e1e1e;
            text-transform: uppercase;
            letter-spacing: 1px;
            position: relative;
        }

        .section-title::after {
            content: '';
            display: block;
            width: 80px;
            height: 5px;
            background: #1d4ed8;
            margin: 10px auto 0 auto;
            border-radius: 10px;
            border: 2px solid #1e1e1e;
        }

        /* GRID PRODUCT */
        .alat-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 35px;
        }

        .alat-card {
            background: white;
            border-radius: 20px;
            overflow: hidden;
            border: 4px solid #1e1e1e;
            box-shadow: 6px 6px 0px #1e1e1e;
            transition: transform 0.3s, box-shadow 0.3s;
            display: flex;
            flex-direction: column;
        }

        .alat-card:hover {
            transform: translate(-4px, -4px);
            box-shadow: 10px 10px 0px #1e1e1e;
        }

        .alat-img-wrapper {
            width: 100%;
            height: 220px;
            background: #e2e8f0;
            border-bottom: 4px solid #1e1e1e;
            position: relative;
            overflow: hidden;
        }

        .alat-card img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.5s;
        }

        .alat-card:hover img {
            transform: scale(1.05);
        }

        .alat-body {
            padding: 25px;
            display: flex;
            flex-direction: column;
            flex-grow: 1;
        }

        .alat-body h3 {
            font-size: 22px;
            font-weight: 800;
            margin-bottom: 12px;
            color: #1e1e1e;
        }

        .alat-info-text {
            font-size: 14px;
            font-weight: 600;
            color: #4b5563;
            margin-bottom: 6px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .badge-status {
            align-self: flex-start;
            margin-top: auto;
            background: #10b981;
            color: white;
            padding: 6px 16px;
            border-radius: 12px;
            font-weight: 700;
            font-size: 13px;
            border: 2px solid #1e1e1e;
            box-shadow: 2px 2px 0px #1e1e1e;
        }

        /* GRID FITUR */
        .fitur-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 30px;
        }

        .fitur-card {
            background: #fef08a;
            padding: 40px 30px;
            border-radius: 20px;
            text-align: center;
            border: 4px solid #1e1e1e;
            box-shadow: 6px 6px 0px #1e1e1e;
            transition: 0.3s;
        }

        .fitur-card:hover {
            transform: translateY(-5px);
        }

        .fitur-card-2 { background: #e0e7ff; }
        .fitur-card-3 { background: #fbcfe8; }

        .fitur-icon-box {
            width: 80px;
            height: 80px;
            margin: 0 auto 20px auto;
            background: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 32px;
            color: #1e1e1e;
            border: 3px solid #1e1e1e;
            box-shadow: 3px 3px 0px #1e1e1e;
        }

        .fitur-card h3 {
            font-size: 22px;
            font-weight: 800;
            margin-bottom: 10px;
        }

        .fitur-card p {
            font-size: 15px;
            color: #374151;
            font-weight: 500;
            line-height: 1.5;
        }

        /* FOOTER */
        .footer {
            background: #0f172a;
            color: white;
            text-align: center;
            padding: 30px;
            font-weight: 600;
            border-top: 4px solid #1e1e1e;
        }

        /* RESPONSIVE */
        @media(max-width: 768px) {
            .landing-navbar { padding: 15px 25px; }
            .hero { flex-direction: column; padding: 40px 25px; text-align: center; gap: 40px; }
            .hero-text { width: 100%; }
            .hero-text h1 { font-size: 36px; }
            .hero-image { width: 100%; }
            .section { padding: 60px 25px; }
        }
    </style>
</head>
<body>

<div class="landing-navbar">
    <div class="logo">
        <i class="fas fa-toolbox" style="color: #facc15;"></i> Sistem Peminjaman Alat
    </div>
    <div class="landing-nav-links">
        <a href="#alat">Daftar Alat</a>
        <a href="#fitur">Fitur Utama</a>
        <a href="/login" class="btn-login">Mulai Login <i class="fas fa-arrow-right"></i></a>
    </div>
</div>

<div class="hero">
    <div class="hero-text" data-aos="fade-right" data-aos-duration="1000">
        <h1>Sistem Peminjaman Alat Sekolah Modern</h1>
        <p>Kelola peminjaman, pelacakan stok, dan pengembalian inventaris alat praktikum serta fasilitas sekolah secara aman, teratur, dan serba digital.</p>
        <a href="/login" class="hero-btn">Pinjam Alat Sekarang <i class="fas fa-hand-holding"></i></a>
    </div>
    <div class="hero-image" data-aos="fade-left" data-aos-duration="1000">
        @if($alats->count() && $alats->first()->foto)
            <img src="{{ asset('foto_alat/'.$alats->first()->foto) }}" alt="Hero Image">
        @else
            <img src="https://images.unsplash.com/photo-1581092160607-ee22621dd758?q=80&w=500" alt="Default Hero Image">
        @endif
    </div>
</div>

<div class="section" id="alat">
    <h2 class="section-title" data-aos="fade-up">Alat yang Tersedia</h2>
    <div class="alat-grid">
        @forelse($alats as $alat)
            <div class="alat-card" data-aos="zoom-in" data-aos-duration="600">
                <div class="alat-img-wrapper">
                    @if($alat->foto)
                        <img src="{{ asset('foto_alat/'.$alat->foto) }}" alt="{{ $alat->nama_alat }}">
                    @else
                        <img src="https://images.unsplash.com/photo-1534224039826-c7a0dea0e66a?q=80&w=500" alt="No Image">
                    @endif
                </div>
                <div class="alat-body">
                    <h3>{{ $alat->nama_alat }}</h3>
                    <div class="alat-info-text">
                        <i class="fas fa-layer-group" style="width: 20px; color: #1d4ed8;"></i> Total Stok: {{ $alat->stok }} Unit
                    </div>
                    <div class="alat-info-text">
                        <i class="fas fa-star" style="width: 20px; color: #facc15;"></i> Kondisi: {{ ucfirst($alat->kondisi) }}
                    </div>
                    <span class="badge-status" style="background-color: {{ $alat->status == 'tersedia' ? '#10b981' : '#ef4444' }}">
                        <i class="fas fa-circle-check"></i> {{ ucfirst($alat->status) }}
                    </span>
                </div>
            </div>
        @empty
            <div style="grid-column: 1/-1; text-align: center; padding: 40px; background: white; border: 4px dashed #1e1e1e; border-radius: 20px;">
                <i class="fas fa-box-open" style="font-size: 45px; margin-bottom: 10px; color: #9ca3af;"></i>
                <p style="font-weight: bold; color: #4b5563;">Belum ada data perangkat atau alat yang dimasukkan.</p>
            </div>
        @endforelse
    </div>
</div>

<div class="section" id="fitur">
    <h2 class="section-title" data-aos="fade-up">Fitur Keunggulan Sistem</h2>
    <div class="fitur-grid">
        <div class="fitur-card" data-aos="fade-up" data-aos-delay="100">
            <div class="fitur-icon-box"><i class="fas fa-shipping-fast"></i></div>
            <h3>Peminjaman Cepat</h3>
            <p>Ajukan permohonan pinjam alat langsung secara online tanpa perlu mengisi formulir kertas manual.</p>
        </div>
        <div class="fitur-card fitur-card-2" data-aos="fade-up" data-aos-delay="200">
            <div class="fitur-icon-box"><i class="fas fa-clock-rotate-left"></i></div>
            <h3>Pantau Pengembalian</h3>
            <p>Sistem notifikasi terintegrasi memastikan pengembalian barang tepat waktu sesuai tenggat jadwal.</p>
        </div>
        <div class="fitur-card fitur-card-3" data-aos="fade-up" data-aos-delay="300">
            <div class="fitur-icon-box"><i class="fas fa-file-shield"></i></div>
            <h3>Laporan Otomatis</h3>
            <p>Rekapitulasi log aktivitas peminjaman tercatat rapi untuk mempermudah tugas pengawasan guru/petugas.</p>
        </div>
    </div>
</div>

<div class="footer">
    © {{ date('Y') }} Sistem Peminjaman Alat Sekolah. All Rights Reserved.
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.js"></script>
<script>
    AOS.init({
        once: true
    });
</script>
</body>
</html>