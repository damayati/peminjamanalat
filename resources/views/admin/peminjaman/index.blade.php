@extends('layouts.app')

@section('title','Data Peminjaman')

@section('content')

<div class="card" style="
    border:3px solid #000;
    border-radius:20px;
    padding:30px;
    background:#fff;
    box-shadow:5px 5px 0 #000;
    margin:20px;
">

<h2 style="margin-bottom:20px;">
    Data Peminjaman
</h2>

<table width="100%" border="1" cellspacing="0" cellpadding="10">

    <thead style="background:#7c3aed;color:white;">
        <tr>
            <th>No</th>
            <th>Nama</th>
            <th>Daftar Alat</th>
            <th>Tgl Pinjam</th>
            <th>Tgl Kembali</th>
            <th>Status</th>
            <th>Aksi</th>
        </tr>
    </thead>

    <tbody>

    @forelse($peminjamans as $p)

    <tr>

        <td align="center">
            {{ $loop->iteration }}
        </td>

        <td>
            {{ $p->user->nama }}
        </td>

        <td>

            @foreach($p->details as $detail)

                • {{ $detail->alat->nama_alat }}
                ({{ $detail->jumlah }})

                <br>

            @endforeach

        </td>

        <td align="center">
            {{ $p->tanggal_pinjam }}
        </td>

        <td align="center">
            {{ $p->tanggal_kembali }}
        </td>

        <td align="center">

            @if($p->status == 'pending')

                <span style="
                background:#fef3c7;
                color:#92400e;
                padding:5px 12px;
                border-radius:15px;
                ">
                    Pending
                </span>

            @elseif($p->status == 'approved')

                <span style="
                background:#dcfce7;
                color:#166534;
                padding:5px 12px;
                border-radius:15px;
                ">
                    Approved
                </span>

            @elseif($p->status == 'rejected')

                <span style="
                background:#fee2e2;
                color:#991b1b;
                padding:5px 12px;
                border-radius:15px;
                ">
                    Rejected
                </span>

            @endif

        </td>

        <td align="center">

            @if($p->status == 'pending')

                <a href="/admin/peminjamans/{{ $p->id }}/approve"
                   style="
                   background:#22c55e;
                   color:white;
                   padding:8px 15px;
                   border-radius:5px;
                   text-decoration:none;
                   ">
                    Approve
                </a>

                <a href="/admin/peminjamans/{{ $p->id }}/reject"
                   style="
                   background:#ef4444;
                   color:white;
                   padding:8px 15px;
                   border-radius:5px;
                   text-decoration:none;
                   ">
                    Reject
                </a>

            @else

                No Action

            @endif

        </td>

    </tr>

    @empty

    <tr>
        <td colspan="7" align="center">
            Belum ada data peminjaman
        </td>
    </tr>

    @endforelse

    </tbody>

</table>


</div>

@endsection
