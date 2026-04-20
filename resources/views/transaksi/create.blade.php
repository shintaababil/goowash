@extends('adminlte::page')

@section('title', 'Tambah Transaksi')

@section('content_header')
    <h1>Tambah Transaksi</h1>
@stop

@section('content')
<div class="row">
<div class="col-md-8 offset-md-2">

<div class="card shadow">
<div class="card-header bg-primary">
    <h3 class="card-title text-white">
        <i class="fas fa-cash-register"></i> Form Transaksi
    </h3>
</div>

<div class="card-body">

<form action="{{ route('transaksi.store') }}" method="POST">
@csrf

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
<label><b>Pilih Customer</b></label>
<select name="customer_id" class="form-control">
    <option value="">-- Customer Baru --</option>
    @foreach($customers as $c)
        <option value="{{ $c->id }}">{{ $c->nama_customer }}</option>
    @endforeach
</select>
</div>

<div class="card bg-light p-3 mb-3">
<h5><i class="fas fa-user-plus"></i> Tambah Customer Baru</h5>

<input type="text" name="nama_customer" class="form-control mb-2" placeholder="Nama Customer">
<input type="text" name="no_hp" class="form-control mb-2" placeholder="No HP">
<textarea name="alamat" class="form-control mb-2" placeholder="Alamat"></textarea>

<div class="form-check mt-2">
    <input type="checkbox" name="is_member" value="1" class="form-check-input" id="member">
    <label class="form-check-label">Member (Diskon 10%)</label>
</div>
</div>

{{-- ================= SERVICE ================= --}}
<div class="row">
<div class="col-md-6">
<label><b>Service</b></label>
<select name="service_id" id="service" class="form-control">
    @foreach($services as $s)
    <option value="{{ $s->id }}" data-harga="{{ $s->harga }}">
        {{ $s->nama_layanan }} (Rp {{ number_format($s->harga) }})
    </option>
    @endforeach
</select>
</div>

<div class="col-md-6">
<label><b>Qty / Berat</b></label>
<input type="number" name="berat" id="berat" class="form-control" placeholder="Masukkan jumlah">
</div>
</div>

{{-- ================= PERHITUNGAN ================= --}}
<div class="card bg-light p-3 mt-3">
<h5><i class="fas fa-calculator"></i> Perhitungan</h5>

<div class="row">
<div class="col-md-4">
<label>Subtotal</label>
<input type="text" id="harga" class="form-control" readonly>
</div>

<div class="col-md-4">
<label>Diskon</label>
<input type="text" id="diskon" class="form-control" readonly>
</div>

<div class="col-md-4">
<label>Total Bayar</label>
<input type="text" id="total" class="form-control font-weight-bold" readonly>
</div>
</div>
</div>

{{-- ================= STATUS ================= --}}
<div class="form-group mt-3">
<label><b>Status</b></label>
<select name="status" class="form-control">
    <option value="proses">Diproses</option>
    <option value="selesai">Selesai</option>
    <option value="diambil">Diambil</option>
</select>
</div>

{{-- ================= BUTTON ================= --}}
<div class="mt-4 text-right">
<button type="submit" class="btn btn-success">
    <i class="fas fa-save"></i> Simpan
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
let member = document.getElementById('member');

function hitung() {
    let h = service.options[service.selectedIndex].dataset.harga || 0;
    let q = berat.value || 0;

    let subtotal = h * q;
    let d = 0;

    if (member && member.checked) {
        d = subtotal * 0.1;
    }

    harga.value = "Rp " + subtotal;
    diskon.value = "Rp " + d;
    total.value = "Rp " + (subtotal - d);
}

service.addEventListener('change', hitung);
berat.addEventListener('keyup', hitung);
member.addEventListener('change', hitung);
</script>

@stop