@extends('layouts.app')

@section('title','Laporan Peminjaman')

@section('content')

<div class="card" style="
    border: 3px solid #000000;
    border-radius: 20px;
    padding: 30px;
    background-color: #ffffff;
    box-shadow: 5px 5px 0px #000000;
    margin: 20px;
">

<div style="
display:flex;
justify-content:space-between;
align-items:center;
margin-bottom:25px;
">

    <h2 style="font-weight: bold; color: #000000; margin: 0;">
        Laporan Data Peminjaman
    </h2>

    <button
    onclick="window.print()"
    style="
    background:#7c3aed;
    color:white;
    padding:10px 20px;
    border-radius:10px;
    font-weight:bold;
    border:2px solid #000000;
    box-shadow:2px 2px 0px #000000;
    cursor:pointer;
    ">
        Cetak Laporan
    </button>

</div>

<table width="100%" style="
border-collapse:collapse;
border:2px solid #000000;
background-color:#f9f9f9;
">

    <thead>

        <tr style="
        background:#7c3aed;
        color:white;
        border-bottom:2px solid #000000;
        ">

            <th style="padding:15px;border-right:2px solid #000000;">
                No
            </th>

            <th style="padding:15px;border-right:2px solid #000000;">
                Peminjam
            </th>

            <th style="padding:15px;border-right:2px solid #000000;">
                Daftar Alat
            </th>

            <th style="padding:15px;border-right:2px solid #000000;">
                Tgl Pinjam
            </th>

            <th style="padding:15px;border-right:2px solid #000000;">
                Tgl Kembali
            </th>

            <th style="padding:15px;border-right:2px solid #000000;">
                Total Item
            </th>

            <th style="padding:15px;">
                Status
            </th>

        </tr>

    </thead>

    <tbody>

    @forelse($peminjamans as $p)

    <tr style="border-bottom:2px solid #000000;">

        <td style="
        padding:15px;
        border-right:2px solid #000000;
        text-align:center;
        ">
            {{ $loop->iteration }}
        </td>

        <td style="
        padding:15px;
        border-right:2px solid #000000;
        ">
            {{ $p->user->nama }}
        </td>

        <td style="
        padding:15px;
        border-right:2px solid #000000;
        ">

            @foreach($p->details as $detail)

                • {{ $detail->alat->nama_alat }}
                ({{ $detail->jumlah }})
                <br>

            @endforeach

        </td>

        <td style="
        padding:15px;
        border-right:2px solid #000000;
        text-align:center;
        ">
            {{ $p->tanggal_pinjam }}
        </td>

        <td style="
        padding:15px;
        border-right:2px solid #000000;
        text-align:center;
        ">
            {{ $p->tanggal_kembali }}
        </td>

        <td style="
        padding:15px;
        border-right:2px solid #000000;
        text-align:center;
        font-weight:bold;
        ">
            {{ $p->details->sum('jumlah') }}
        </td>

        <td style="
        padding:15px;
        text-align:center;
        ">

            @if($p->status == 'approved')

                <span style="
                background:#dcfce7;
                color:#166534;
                padding:6px 14px;
                border-radius:20px;
                font-weight:bold;
                ">
                    APPROVED
                </span>

            @elseif($p->status == 'pending')

                <span style="
                background:#fef3c7;
                color:#92400e;
                padding:6px 14px;
                border-radius:20px;
                font-weight:bold;
                ">
                    PENDING
                </span>

            @elseif($p->status == 'rejected')

                <span style="
                background:#fee2e2;
                color:#991b1b;
                padding:6px 14px;
                border-radius:20px;
                font-weight:bold;
                ">
                    REJECTED
                </span>

            @elseif($p->status == 'selesai')

                <span style="
                background:#dbeafe;
                color:#1d4ed8;
                padding:6px 14px;
                border-radius:20px;
                font-weight:bold;
                ">
                    SELESAI
                </span>

            @endif

        </td>

    </tr>

    @empty

    <tr>

        <td colspan="7" style="
        text-align:center;
        padding:30px;
        font-weight:bold;
        ">
            Belum ada data laporan
        </td>

    </tr>

    @endforelse

    </tbody>

</table>

</div>

@endsection
