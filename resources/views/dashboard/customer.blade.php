@extends('adminlte::page')

@section('title', 'Dashboard Customer')

@section('content_header')
    <h1>Selamat Datang</h1>
@stop

@section('content')

<div class="text-center mb-4">
    <h3>🧺 Laundry Bersih & Cepat</h3>
    <p>Kami melayani cuci kiloan, setrika, dan dry cleaning</p>
</div>

{{-- BUTTON --}}
<div class="row mb-4">
    <div class="col-md-12 text-center">
        <a href="{{ route('transaksi.create') }}" class="btn btn-primary btn-lg">
            ➕ Buat Transaksi Laundry
        </a>
    </div>
</div>

{{-- INFO SERVICE --}}
<div class="row mb-4">

    <div class="col-md-4">
        <div class="alert alert-info text-center">
            💧 Cuci Kiloan
        </div>
    </div>

    <div class="col-md-4">
        <div class="alert alert-success text-center">
            👕 Setrika Rapih
        </div>
    </div>

    <div class="col-md-4">
        <div class="alert alert-warning text-center">
            ✨ Dry Cleaning
        </div>
    </div>

</div>

{{-- RIWAYAT --}}
<div class="card">
    <div class="card-header bg-primary text-white">
        <h5 class="mb-0">📦 Riwayat Pesanan Kamu</h5>
    </div>

    <div class="card-body p-0">

        <table class="table table-bordered table-striped mb-0">
            <thead class="thead-dark">
                <tr>
                    <th>No</th>
                    <th>Service</th>
                    <th>Berat (Kg)</th>
                    <th>Total</th>
                    <th>Status</th>
                    <th>Tanggal</th>
                </tr>
            </thead>

            <tbody>

                @php $transaksis = $transaksis ?? collect(); @endphp

                @forelse ($transaksis as $i => $trx)
                    <tr>
                        <td>{{ $i + 1 }}</td>

                        <td>
                            {{ optional($trx->service)->nama_layanan ?? '-' }}
                        </td>

                        <td>{{ $trx->qty }}</td>

                        <td>
                            Rp {{ number_format($trx->total_bayar, 0, ',', '.') }}
                        </td>

                        <td>
                            @if($trx->status == 'proses')
                                <span class="badge badge-warning">Proses</span>
                            @elseif($trx->status == 'selesai')
                                <span class="badge badge-success">Selesai</span>
                            @else
                                <span class="badge badge-primary">Diambil</span>
                            @endif
                        </td>

                        <td>
                            {{ optional($trx->created_at)->format('d-m-Y') }}
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted">
                            Belum ada pesanan
                        </td>
                    </tr>
                @endforelse

            </tbody>
        </table>

    </div>
</div>

@stop