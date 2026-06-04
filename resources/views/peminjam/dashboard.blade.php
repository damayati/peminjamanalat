@extends('layouts.app')

@section('title','Dashboard Peminjam')

@section('content')

<div style="padding: 20px;">

    <div class="card" style="
        border: 3px solid #000000;
        border-radius: 20px;
        padding: 25px;
        background-color: #ffffff;
        box-shadow: 5px 5px 0px #000000;
        margin-bottom: 25px;
    ">
        <h2 style="font-weight: bold; color: #000000; margin: 0 0 8px 0; font-size: 24px;">
            👋 Selamat Datang, {{ auth()->user()->nama }}
        </h2>
        <p style="color: #64748b; margin: 0; font-size: 15px;">
            Silakan lakukan peminjaman alat.
        </p>
    </div>

    <div style="
        display: flex; 
        gap: 25px; 
        flex-wrap: wrap;
    ">

        <a href="/peminjam/daftar-alat" style="
            flex: 1;
            min-width: 250px;
            border: 3px solid #000000;
            border-radius: 15px;
            padding: 25px;
            background-color: #3498db; /* Biru Solid */
            color: #ffffff;
            text-decoration: none;
            box-shadow: 5px 5px 0px #000000;
            transition: transform 0.1s ease;
            display: block;
        " onmouseover="this.style.transform='translate(-2px, -2px)'" onmouseout="this.style.transform='translate(0px, 0px)'">
            
            <h4 style="margin: 0 0 12px 0; font-size: 14px; text-transform: uppercase; letter-spacing: 1px; font-weight: bold; display: flex; align-items: center; gap: 8px; opacity: 0.9;">
                <i class="fas fa-toolbox"></i> Total Alat
            </h4>
            <h2 style="margin: 0; font-size: 42px; font-weight: 900; line-height: 1;">
                {{ $totalAlat }}
            </h2>
            
        </a>

        <a href="/peminjam/peminjaman-saya" style="
            flex: 1;
            min-width: 250px;
            border: 3px solid #000000;
            border-radius: 15px;
            padding: 25px;
            background-color: #e67e22; /* Oranye Solid */
            color: #ffffff;
            text-decoration: none;
            box-shadow: 5px 5px 0px #000000;
            transition: transform 0.1s ease;
            display: block;
        " onmouseover="this.style.transform='translate(-2px, -2px)'" onmouseout="this.style.transform='translate(0px, 0px)'">
            
            <h4 style="margin: 0 0 12px 0; font-size: 14px; text-transform: uppercase; letter-spacing: 1px; font-weight: bold; display: flex; align-items: center; gap: 8px; opacity: 0.9;">
                <i class="fas fa-file-signature"></i> Peminjaman Saya
            </h4>
            <h2 style="margin: 0; font-size: 42px; font-weight: 900; line-height: 1;">
                {{ $totalPinjam }}
            </h2>
            
        </a>

    </div>

</div>

@endsection