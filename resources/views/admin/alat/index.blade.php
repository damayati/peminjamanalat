@extends('layouts.app')

@section('title','Data Alat')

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
    align-items: center;
    margin-bottom:25px;
    ">

        <h2 style="font-weight: bold; color: #000000; margin: 0;">Data Alat</h2>

        <a href="/admin/alats/create"
        style="
        background:#00a65a;
        color:white;
        padding:10px 20px;
        border-radius:10px;
        text-decoration:none;
        font-weight: bold;
        border: 2px solid #000000;
        box-shadow: 2px 2px 0px #000000;
        display: inline-flex;
        align-items: center;
        ">
            + Tambah Alat
        </a>

    </div>

    <table
    style="
    width:100%;
    border-collapse:collapse;
    border: 2px solid #000000;
    background-color: #f9f9f9;
    ">
        <thead>
            <tr style="background:#7c3aed; color:white; border-bottom: 2px solid #000000;">
                <th style="padding:12px; text-transform: uppercase; font-size: 14px; border-right: 2px solid #000000; text-align: center; width: 80px;">Foto</th>
                <th style="padding:12px; text-transform: uppercase; font-size: 14px; border-right: 2px solid #000000; text-align: left;">Nama</th>
                <th style="padding:12px; text-transform: uppercase; font-size: 14px; border-right: 2px solid #000000; text-align: left;">Kategori</th>
                <th style="padding:12px; text-transform: uppercase; font-size: 14px; border-right: 2px solid #000000; text-align: center; width: 70px;">Stok</th>
                <th style="padding:12px; text-transform: uppercase; font-size: 14px; border-right: 2px solid #000000; text-align: left; width: 100px;">Kondisi</th>
                <th style="padding:12px; text-transform: uppercase; font-size: 14px; border-right: 2px solid #000000; text-align: left; width: 100px;">Status</th>
                <th style="padding:12px; text-transform: uppercase; font-size: 14px; text-align: center; width: 180px;">Aksi</th>
            </tr>
        </thead>

        <tbody>
            @foreach($alats as $alat)
            <tr style="border-bottom: 2px solid #000000;">

                <td style="padding:10px; border-right: 2px solid #000000; text-align: center; vertical-align: middle;">
                    @if($alat->foto)
                        <img 
                        src="/foto_alat/{{ $alat->foto }}" 
                        width="70" 
                        style="border-radius: 5px; max-height: 70px; object-fit: cover;">
                    @endif
                </td>

                <td style="padding:12px; border-right: 2px solid #000000; color: #000000; vertical-align: middle;">
                    {{ $alat->nama_alat }}
                </td>

                <td style="padding:12px; border-right: 2px solid #000000; color: #000000; vertical-align: middle;">
                    {{ $alat->kategori->nama_kategori }}
                </td>

                <td style="padding:12px; border-right: 2px solid #000000; color: #000000; text-align: center; vertical-align: middle;">
                    {{ $alat->stok }}
                </td>

                <td style="padding:12px; border-right: 2px solid #000000; color: #000000; vertical-align: middle;">
                    {{ $alat->kondisi }}
                </td>

                <td style="padding:12px; border-right: 2px solid #000000; color: #000000; vertical-align: middle;">
                    {{ $alat->status }}
                </td>

                <td style="padding:12px; text-align: center; vertical-align: middle; display: flex; justify-content: center; gap: 8px; align-items: center;">
                    
                    <a href="/admin/alats/{{ $alat->id }}/edit" style="
                        background-color: #3498db;
                        color: white;
                        padding: 6px 14px;
                        border-radius: 6px;
                        text-decoration: none;
                        font-weight: bold;
                        font-size: 13px;
                        border: 2px solid #000000;
                        box-shadow: 1px 1px 0px #000000;
                        display: inline-flex;
                        align-items: center;
                    ">
                        Edit
                    </a>

                    <form action="/admin/alats/{{ $alat->id }}" method="POST" style="display:inline; margin: 0;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" onclick="return confirm('Apakah Anda yakin ingin menghapus data ini?')" style="
                            background-color: #e74c3c;
                            color: white;
                            padding: 6px 14px;
                            border-radius: 6px;
                            font-weight: bold;
                            font-size: 13px;
                            border: 2px solid #000000;
                            box-shadow: 1px 1px 0px #000000;
                            cursor: pointer;
                            display: inline-flex;
                            align-items: center;
                        ">
                            Hapus
                        </button>
                    </form>

                </td>

            </tr>
            @endforeach
        </tbody>
    </table>

</div>

@endsection