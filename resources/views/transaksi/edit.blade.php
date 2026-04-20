@extends('adminlte::page')

@section('title', 'Edit Transaksi')

@section('content_header')
    <h1>Edit Transaksi</h1>
@stop

@section('content')
<div class="row">
<div class="col-md-8 offset-md-2">

<div class="card shadow">
<div class="card-header bg-warning">
    <h3 class="card-title text-white">
        <i class="fas fa-edit"></i> Form Edit Transaksi
    </h3>
</div>

<div class="card-body">

<form action="{{ route('transaksi.update', $transaksi->id) }}" method="POST">
@csrf
@method('PUT')

{{-- ERROR --}}
@if($errors->any())
<div class="alert alert-danger">
<ul>
@foreach($errors->all() as $error)
<li>{{ $error }}</li>
@endforeach
</ul>
</div>
@endif

{{-- ================= CUSTOMER ================= --}}
<div class="mb-3">
<label><b>Customer</b></label>
<select name="customer_id" class="form-control">
    @foreach($customers as $c)
    <option value="{{ $c->id }}"
    {{ old('customer_id', $transaksi->customer_id) == $c->id ? 'selected' : '' }}>
        {{ $c->nama_customer }}
    </option>
    @endforeach
</select>
</div>

{{-- ================= SERVICE ================= --}}
<div class="row">
<div class="col-md-6">
<label><b>Service</b></label>
<select name="service_id" id="service" class="form-control">
    @foreach($services as $s)
    <option value="{{ $s->id }}"
        data-harga="{{ $s->harga }}"
        {{ old('service_id', $transaksi->service_id) == $s->id ? 'selected' : '' }}>
        {{ $s->nama_layanan }} (Rp {{ number_format($s->harga) }})
    </option>
    @endforeach
</select>
</div>

<div class="col-md-6">
<label><b>Qty / Berat</b></label>
<input type="number" name="berat" id="berat"
    value="{{ old('berat', $transaksi->qty) }}"
    class="form-control">
</div>
</div>

{{-- ================= PERHITUNGAN ================= --}}
<div class="card bg-light p-3 mt-3">
<h5><i class="fas fa-calculator"></i> Perhitungan</h5>

<div class="row">
<div class="col-md-4">
<label>Subtotal</label>
<input type="text" id="harga" class="form-control" readonly
    value="Rp {{ number_format($transaksi->total_harga) }}">
</div>

<div class="col-md-4">
<label>Diskon</label>
<input type="text" id="diskon" class="form-control" readonly
    value="Rp {{ number_format($transaksi->diskon) }}">
</div>

<div class="col-md-4">
<label>Total Bayar</label>
<input type="text" id="total" class="form-control font-weight-bold" readonly
    value="Rp {{ number_format($transaksi->total_bayar) }}">
</div>
</div>
</div>

{{-- ================= STATUS ================= --}}
<div class="mt-3">
<label><b>Status</b></label>
<select name="status" class="form-control">

    <option value="proses"
    {{ old('status', $transaksi->status) == 'proses' ? 'selected' : '' }}>
    Diproses
    </option>

    <option value="selesai"
    {{ old('status', $transaksi->status) == 'selesai' ? 'selected' : '' }}>
    Selesai
    </option>

    <option value="diambil"
    {{ old('status', $transaksi->status) == 'diambil' ? 'selected' : '' }}>
    Diambil
    </option>

</select>
</div>

{{-- ================= BUTTON ================= --}}
<div class="mt-4 text-right">
<button class="btn btn-warning">
    <i class="fas fa-save"></i> Update
</button>

<a href="{{ route('transaksi.index') }}" class="btn btn-secondary">
    Batal
</a>
</div>

</form>

</div>
</div>

</div>
</div>

{{-- ================= SCRIPT ================= --}}
<script>
let service = document.getElementById('service');
let berat = document.getElementById('berat');
let harga = document.getElementById('harga');
let total = document.getElementById('total');
let diskon = document.getElementById('diskon');

function hitung() {
    let h = service.options[service.selectedIndex].dataset.harga || 0;
    let q = berat.value || 0;

    let subtotal = h * q;
    let d = 0;

    harga.value = "Rp " + subtotal;
    diskon.value = "Rp " + d;
    total.value = "Rp " + (subtotal - d);
}

service.addEventListener('change', hitung);
berat.addEventListener('keyup', hitung);
</script>

@stop