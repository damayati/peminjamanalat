@extends('layouts.app')

@section('title', 'Dashboard Admin')

@section('content')

<div class="welcome-card">
    <div class="welcome-icon">🌍</div>
    <div class="welcome-text">
        <h2>👋 Selamat Datang, {{ auth()->user()->nama }}!</h2>
        <p>Kelola seluruh data sistem peminjaman alat sekolah dengan efisien dan penuh warna.</p>
    </div>
    <div class="welcome-compass">🧭</div>
</div>

<div class="dashboard-grid">
    
    {{-- KOTAK 1: TOTAL USER (Bisa Diklik) --}}
    <a href="/admin/users" class="stat-box bg-box-user">
        <div class="stat-icon-wrapper">
            <i class="fas fa-users"></i>
        </div>
        <div class="stat-info">
            <h3>Total User:</h3>
            <p>{{ $totalUser }} (Admin, Petugas, Peminjam)</p>
        </div>
    </a>

    {{-- KOTAK 2: TOTAL ALAT & KATEGORI (Bisa Diklik) --}}
    <a href="/admin/alats" class="stat-box bg-box-alat">
        <div class="stat-icon-wrapper">
            <i class="fas fa-toolbox"></i>
        </div>
        <div class="stat-info">
            <h3>Total Aset Alat:</h3>
            <p>{{ $totalAlat }} Alat ({{ $totalKategori }} Kategori)</p>
        </div>
    </a>

    {{-- KOTAK 3: TOTAL PEMINJAMAN (Bisa Diklik) --}}
    <a href="/admin/peminjamans" class="stat-box bg-box-pinjam">
        <div class="stat-icon-wrapper">
            <i class="fas fa-file-signature"></i>
        </div>
        <div class="stat-info">
            <h3>Peminjaman Aktif:</h3>
            <p>{{ $totalPeminjaman }} Permintaan Baru / Proses</p>
        </div>
    </a>

    {{-- KOTAK 4: TOTAL PENGEMBALIAN / RIWAYAT (Bisa Diklik) --}}
    <a href="/admin/pengembalian" class="stat-box bg-box-kembali">
        <div class="stat-icon-wrapper">
            <i class="fas fa-rotate-left"></i>
        </div>
        <div class="stat-info">
            <h3>Total Pengembalian:</h3>
            <p>{{ $totalPeminjam }} Data Selesai Diarsip</p>
        </div>
    </a>

    {{-- KOTAK 5: LOG & LAPORAN AKTIVITAS (Bisa Diklik) --}}
    <a href="/admin/log-activity" class="stat-box bg-box-log">
        <div class="stat-icon-wrapper">
            <i class="fas fa-clock-rotate-left"></i>
        </div>
        <div class="stat-info">
            <h3>Aktivitas Terbaru:</h3>
            <p>Cek Aktivitas User, Log Sistem & Cetak Laporan</p>
        </div>
    </a>

</div>

{{-- ALUR KERJA ILUSTRASI DI BAGIAN BAWAH (SEPERTI GAMBAR 2) --}}
<div class="workflow-section">
    <h4>ALUR KERJA PEMINJAMAN ALAT SEKOLAH</h4>
    <div class="workflow-gallery">
        <div class="workflow-item">🎒<p>Pilih Alat</p></div>
        <div class="workflow-item">📋<p>Ajukan Pinjaman</p></div>
        <div class="workflow-item">🤝<p>Verifikasi Petugas</p></div>
        <div class="workflow-item">⚙️<p>Gunakan Alat</p></div>
        <div class="workflow-item">🔄<p>Kembalikan</p></div>
    </div>
</div>

@endsection