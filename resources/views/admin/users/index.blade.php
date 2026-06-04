@extends('layouts.app')

@section('title','Data User')

@section('content')

<div style="
background:#fffaf0;
border-radius:25px;
padding:25px;
box-shadow:0 10px 30px rgba(0,0,0,.08);
">

    <!-- HEADER -->

    <div style="
    background:linear-gradient(135deg,#1e1b8f,#2563eb);
    border-radius:20px;
    padding:25px;
    color:white;
    margin-bottom:25px;
    position:relative;
    ">

        <h1 style="
        font-size:40px;
        margin-bottom:5px;
        font-family:Georgia;
        ">
            MANAJEMEN USER
        </h1>

        <p>
            Kelola Admin, Petugas, dan Peminjam Sistem
        </p>

        <div style="
        position:absolute;
        right:30px;
        top:20px;
        text-align:center;
        ">

            <div style="
            width:80px;
            height:80px;
            border-radius:50%;
            background:gold;
            color:#1e3a8a;
            display:flex;
            justify-content:center;
            align-items:center;
            font-size:40px;
            font-weight:bold;
            border:5px solid #fde68a;
            ">
                {{ $users->count() }}
            </div>

            <div style="
            margin-top:8px;
            font-weight:bold;
            ">
                Total User
            </div>

        </div>

    </div>

    <!-- TOOLBAR -->

    <div style="
    display:flex;
    justify-content:space-between;
    align-items:center;
    margin-bottom:20px;
    ">

        <a href="/admin/users/create"
        style="
        background:#16a34a;
        color:white;
        text-decoration:none;
        padding:12px 20px;
        border-radius:10px;
        font-weight:bold;
        ">
            <i class="fas fa-plus-circle"></i>
            Tambah User
        </a>

        <input
        type="text"
        id="searchUser"
        placeholder="Search user..."
        style="
        width:260px;
        padding:12px;
        border:none;
        background:#dbeafe;
        border-radius:10px;
        outline:none;
        ">

    </div>

    <!-- TABLE -->

    <div style="
    background:#bbf7d0;
    padding:15px;
    border-radius:15px;
    ">

        <table
        id="userTable"
        style="
        width:100%;
        border-collapse:collapse;
        overflow:hidden;
        ">

            <thead>

            <tr style="
            background:#0f172a;
            color:white;
            ">

                <th style="padding:15px">No</th>
                <th>Nama</th>
                <th>Username</th>
                <th>Role</th>
                <th>Aksi</th>

            </tr>

            </thead>

            <tbody>

            @foreach($users as $u)

            <tr style="
            background:white;
            border-bottom:2px solid #e5e7eb;
            ">

                <td style="padding:15px;text-align:center;">
                    {{ $loop->iteration }}
                </td>

                <td>{{ $u->nama }}</td>

                <td>{{ $u->username }}</td>

                <td>

                    @if($u->role=='admin')

                        <span style="
                        background:#e11d48;
                        color:white;
                        padding:7px 14px;
                        border-radius:8px;
                        font-weight:bold;
                        ">
                            ADMIN
                        </span>

                    @elseif($u->role=='petugas')

                        <span style="
                        background:#16a34a;
                        color:white;
                        padding:7px 14px;
                        border-radius:8px;
                        font-weight:bold;
                        ">
                            PETUGAS
                        </span>

                    @else

                        <span style="
                        background:#2563eb;
                        color:white;
                        padding:7px 14px;
                        border-radius:8px;
                        font-weight:bold;
                        ">
                            PEMINJAM
                        </span>

                    @endif

                </td>

                <td>

                    <a
                    href="/admin/users/{{ $u->id }}/edit"
                    style="
                    background:#3b82f6;
                    color:white;
                    padding:8px 12px;
                    border-radius:8px;
                    text-decoration:none;
                    margin-right:5px;
                    ">
                        Edit
                    </a>

                    <form
                    action="/admin/users/{{ $u->id }}"
                    method="POST"
                    style="display:inline;">

                        @csrf
                        @method('DELETE')

                        <button
                        onclick="return confirm('Hapus user?')"
                        style="
                        background:#ef4444;
                        color:white;
                        border:none;
                        padding:8px 12px;
                        border-radius:8px;
                        cursor:pointer;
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

</div>

<script>

document
.getElementById('searchUser')
.addEventListener('keyup', function(){

let filter =
this.value.toLowerCase();

let rows =
document.querySelectorAll(
'#userTable tbody tr'
);

rows.forEach(function(row){

let text =
row.innerText.toLowerCase();

row.style.display =
text.includes(filter)
? ''
: 'none';

});

});

</script>

@endsection