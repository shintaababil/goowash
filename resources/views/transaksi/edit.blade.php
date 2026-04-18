@extends('adminlte::page')

@section('title', 'Edit Transaksi')

@section('content_header')
    <h1>Edit Transaksi</h1>
@stop

@section('content')
<div class="card">
    <div class="card-body">
        <form action="{{ route('transaksi.update', $transaksi->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label>Customer</label>
                <select name="customer_id"
                    class="form-control @error('customer_id') is-invalid @enderror" required>
                    @foreach($customers as $c)
                        <option value="{{ $c->id }}"
                            {{ old('customer_id', $transaksi->customer_id) == $c->id ? 'selected' : '' }}>
                            {{ $c->nama_customer }}
                        </option>
                    @endforeach
                </select>

                @error('customer_id')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label>Layanan</label>
                <select name="service_id"
                    class="form-control @error('service_id') is-invalid @enderror" required>
                    @foreach($services as $s)
                        <option value="{{ $s->id }}"
                            {{ old('service_id', $transaksi->service_id) == $s->id ? 'selected' : '' }}>
                            {{ $s->nama_layanan }} - Rp {{ number_format($s->harga, 0, ',', '.') }}
                        </option>
                    @endforeach
                </select>

                @error('service_id')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label>Qty</label>
                <input type="number" name="qty"
                    class="form-control @error('qty') is-invalid @enderror"
                    value="{{ old('qty', $transaksi->qty) }}" required>

                @error('qty')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <button class="btn btn-primary">Update</button>
            <a href="{{ route('transaksi.index') }}" class="btn btn-secondary">Batal</a>
        </form>
    </div>
</div>
@stop