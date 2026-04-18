<?php

namespace App\Http\Controllers;

use App\Models\Transaksi;
use App\Models\Customer;
use App\Models\Service;
use Illuminate\Http\Request;

class TransaksiController extends Controller
{
    public function index()
    {
        $transaksis = Transaksi::with(['customer', 'service'])
            ->latest()
            ->paginate(5);

        return view('transaksi.index', compact('transaksis'));
    }

    public function create()
    {
        $customers = Customer::all();
        $services = Service::all();

        return view('transaksi.create', compact('customers', 'services'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'customer_id' => 'required|exists:customers,id',
            'service_id'  => 'required|exists:services,id',
            'qty'         => 'required|integer|min:1',
        ]);

        $service = Service::findOrFail($data['service_id']);
        $customer = Customer::with('member')->findOrFail($data['customer_id']);

        // total
        $total = $service->harga * $data['qty'];

        // diskon 10% kalau member
        $diskon = $customer->member ? ($total * 0.1) : 0;

        $total_bayar = $total - $diskon;

        Transaksi::create([
            'customer_id' => $data['customer_id'],
            'service_id'  => $data['service_id'],
            'qty'         => $data['qty'],
            'total_harga' => $total,
            'diskon'      => $diskon,
            'total_bayar' => $total_bayar,
        ]);

        return redirect()->route('transaksi.index')
            ->with('success', 'Transaksi berhasil ditambahkan!');
    }

    public function destroy($id)
    {
        $transaksi = Transaksi::findOrFail($id);
        $transaksi->delete();

        return redirect()->route('transaksi.index')
            ->with('success', 'Transaksi berhasil dihapus!');
    }
}