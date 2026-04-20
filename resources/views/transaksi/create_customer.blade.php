@extends('adminlte::page')

@section('title', 'Pesan Laundry')

@section('content_header')
    <h1>Pesan Laundry</h1>
@stop

@section('content')

{{-- ERROR VALIDATION --}}
@if ($errors->any())
    <div class="alert alert-danger">
        <ul class="mb-0">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form action="{{ route('transaksi.store') }}" method="POST">
    @csrf

    {{-- CUSTOMER ID (HANYA JIKA SUDAH ADA RELASI CUSTOMER) --}}
    <input type="hidden" name="customer_id" value="{{ optional(auth()->user()->customer)->id }}">

    {{-- SERVICE --}}
    <div class="form-group">
        <label>Pilih Service</label>
        <select name="service_id" id="service_id" class="form-control" required>
            <option value="">-- Pilih Service --</option>
            @foreach($services as $service)
                <option value="{{ $service->id }}" data-harga="{{ $service->harga }}">
                    {{ $service->nama_layanan }} (Rp {{ $service->harga }}/kg)
                </option>
            @endforeach
        </select>
    </div>

    {{-- BERAT --}}
    <div class="form-group">
        <label>Berat (Kg)</label>
        <input type="number" name="berat" id="berat" class="form-control" min="1" required>
    </div>

    {{-- TOTAL --}}
    <div class="form-group">
        <label>Total Harga</label>
        <input type="text" id="total" class="form-control" readonly>
    </div>

    <button class="btn btn-primary">
        🧺 Pesan Laundry
    </button>

</form>

@stop

@section('js')
<script>
    const service = document.getElementById('service_id');
    const berat = document.getElementById('berat');
    const total = document.getElementById('total');

    function hitungTotal() {
        let harga = service.options[service.selectedIndex]?.dataset.harga || 0;
        let qty = berat.value || 0;

        total.value = harga * qty;
    }

    service.addEventListener('change', hitungTotal);
    berat.addEventListener('input', hitungTotal);
</script>
@stop