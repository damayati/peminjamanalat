@extends('layouts.app')

@section('title','Data Pengembalian')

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
        Data Pengembalian
    </h2>

    <table width="100%" border="1" cellspacing="0" cellpadding="10">

        <thead style="background:#7c3aed;color:white;">
            <tr>
                <th>No</th>
                <th>Peminjam</th>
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

                @if($p->status == 'approved')

                    <span style="
                    background:#dcfce7;
                    color:#166534;
                    padding:5px 12px;
                    border-radius:15px;
                    ">
                        Approved
                    </span>

                @else

                    {{ ucfirst($p->status) }}

                @endif

            </td>

            <td align="center">

                <form action="/admin/pengembalian" method="POST">
                    @csrf

                    <input
                        type="hidden"
                        name="peminjaman_id"
                        value="{{ $p->id }}"
                    >

                    <button
                        type="submit"
                        style="
                        background:#10b981;
                        color:white;
                        padding:8px 15px;
                        border:none;
                        border-radius:5px;
                        cursor:pointer;
                        "
                    >
                        Kembalikan
                    </button>

                </form>

            </td>

        </tr>

        @empty

        <tr>
            <td colspan="7" align="center">
                Tidak ada data
            </td>
        </tr>

        @endforelse

        </tbody>

    </table>

</div>

@endsection