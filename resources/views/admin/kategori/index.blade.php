@extends('layouts.app')

@section('title', 'Data Kategori')

@section('content')

<style>
    .kategori-container {
        background: #fdf2f8; 
        border: 4px solid #1e1e1e;
        border-radius: 20px;
        padding: 25px;
        box-shadow: 6px 6px 0px #1e1e1e;
    }

    .kategori-header-actions {
        display: flex;
        justify-content: flex-end;
        margin-bottom: 20px;
    }

    .btn-tambah {
        background-color: #10b981; 
        color: white;
        text-decoration: none;
        padding: 12px 20px;
        font-weight: bold;
        font-size: 15px;
        border: 3px solid #1e1e1e;
        border-radius: 12px;
        box-shadow: 4px 4px 0px #1e1e1e;
        transition: transform 0.1s, box-shadow 0.1s;
        display: inline-flex;
        align-items: center;
        gap: 8px;
    }

    .btn-tambah:hover {
        transform: translate(-2px, -2px);
        box-shadow: 6px 6px 0px #1e1e1e;
    }

    .table-responsive {
        overflow-x: auto;
    }

    .custom-table {
        width: 100%;
        border-collapse: collapse;
        border: 3px solid #1e1e1e;
        background-color: #fffbeb; 
        border-radius: 12px;
        overflow: hidden;
    }

    .custom-table th {
        background-color: #a855f7; 
        color: white;
        font-weight: 800;
        text-transform: uppercase;
        font-size: 14px;
        letter-spacing: 0.5px;
        padding: 15px;
        border: 3px solid #1e1e1e;
        text-align: left;
    }

    .custom-table td {
        padding: 15px;
        border: 3px solid #1e1e1e;
        color: #1e1e1e;
        font-weight: 600;
        font-size: 14px;
        vertical-align: middle;
    }

    .custom-table tbody tr:nth-child(even) {
        background-color: #f0fdf4; 
    }

    .col-no { width: 7%; text-align: center; }
    .col-nama { width: 25%; }
    .col-deskripsi { width: 50%; }
    .col-aksi { width: 18%; text-align: center; }

    .action-group {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 10px; 
    }

    .btn-action {
        text-decoration: none;
        padding: 8px 16px;
        font-weight: bold;
        font-size: 13px;
        border: 2px solid #1e1e1e;
        border-radius: 8px;
        box-shadow: 3px 3px 0px #1e1e1e;
        transition: transform 0.1s, box-shadow 0.1s;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 5px;
    }

    .btn-action:hover {
        transform: translate(-1px, -1px);
        box-shadow: 4px 4px 0px #1e1e1e;
    }

    .btn-edit {
        background-color: #3b82f6; 
        color: white;
    }

    .btn-hapus {
        background-color: #ef4444; 
        color: white;
    }
</style>

<div class="kategori-container">
    
    <div class="kategori-header-actions">
        <a href="/admin/kategori/create" class="btn-tambah">
            <i class="fas fa-plus"></i> Tambah Kategori
        </a>
    </div>

    <div class="table-responsive">
        <table class="custom-table">
            <thead>
                <tr>
                    <th class="col-no">No</th>
                    <th class="col-nama">Nama Kategori</th>
                    <th class="col-deskripsi">Deskripsi</th>
                    <th class="col-aksi">Aksi</th>
                </tr>
            </thead>
            <tbody>
                {{-- Diubah menjadi $kategori --}}
                @foreach($kategori as $item)
                <tr>
                    <td class="col-no">{{ $loop->iteration }}</td>
                    <td class="col-nama">{{ $item->nama_kategori }}</td>
                    <td class="col-deskripsi">{{ $item->deskripsi }}</td>
                    <td class="col-aksi">
                        <div class="action-group">
                            <a href="/admin/kategori/{{ $item->id }}/edit" class="btn-action btn-edit">
                                <i class="fas fa-edit"></i> Edit
                            </a>
                            <form action="/admin/kategori/{{ $item->id }}" method="POST" style="margin:0;" onsubmit="return confirm('Yakin ingin menghapus data ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn-action btn-hapus">
                                    <i class="fas fa-trash"></i> Hapus
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

</div>

@endsection