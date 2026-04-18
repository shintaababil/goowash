<?php

namespace App\Http\Controllers;

use App\Models\Transaksi;

class LaporanController extends Controller
{
    public function index()
    {
        // ambil semua transaksi + data service
        $transaksis = Transaksi::with('service')
            ->latest()
            ->paginate(10);

        // hitung total pendapatan
        $totalPendapatan = Transaksi::sum('total_harga');

        // kirim ke view
        return view('laporan.index', compact('transaksis', 'totalPendapatan'));
    }
}