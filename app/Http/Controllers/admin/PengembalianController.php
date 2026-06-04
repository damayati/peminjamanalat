<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Peminjaman;
use App\Models\Pengembalian;
use App\Models\LogActivity;
use Illuminate\Http\Request;

class PengembalianController extends Controller
{
    public function index()
    {
        $peminjamans = Peminjaman::with([
            'user',
            'details.alat'
        ])
        ->where('status', 'approved')
        ->latest()
        ->get();

        return view(
            'admin.pengembalian.index',
            compact('peminjamans')
        );
    }

    public function store(Request $request)
    {
        $pinjam = Peminjaman::with('details.alat')
            ->findOrFail($request->peminjaman_id);

        Pengembalian::create([
            'peminjaman_id' => $pinjam->id,
            'tanggal_pengembalian' => now(),
            'keterlambatan' => 0,
            'denda' => 0,
            'kondisi_kembali' => 'baik'
        ]);

        foreach ($pinjam->details as $detail) {

            $alat = $detail->alat;

            $alat->update([
                'stok' => $alat->stok + $detail->jumlah
            ]);
        }

        $pinjam->update([
            'status' => 'selesai'
        ]);

        LogActivity::create([
            'user_id' => auth()->id(),
            'aktivitas' => 'Memproses pengembalian transaksi ID '.$pinjam->id
        ]);

        return back()->with(
            'success',
            'Pengembalian berhasil diproses'
        );
    }
}
