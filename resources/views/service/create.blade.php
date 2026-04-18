@extends('adminlte::page')

@section('title', 'Tambah Service')

@section('content_header')
    <h1>Tambah Service</h1>
@stop

@section('content')
<div class="card">
    <div class="card-body">
        <form action="{{ route('service.store') }}" method="POST">
            @csrf 

            <div class="form-group">
                <label>Nama Layanan</label>
                <input type="text" name="nama_layanan"
                    class="form-control @error('nama_layanan') is-invalid @enderror"
                    value="{{ old('nama_layanan') }}" required>

                @error('nama_layanan')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label>Harga</label>
                <input type="number" name="harga"
                    class="form-control @error('harga') is-invalid @enderror"
                    value="{{ old('harga') }}" required>

                @error('harga')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label>Satuan</label>
                <select name="satuan"
                    class="form-control @error('satuan') is-invalid @enderror" required>
                    <option value="">-- Pilih Satuan --</option>
                    <option value="kg" {{ old('satuan') == 'kg' ? 'selected' : '' }}>Kg</option>
                    <option value="pcs" {{ old('satuan') == 'pcs' ? 'selected' : '' }}>Pcs</option>
                </select>

                @error('satuan')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <button class="btn btn-primary">Simpan</button>
            <a href="{{ route('service.index') }}" class="btn btn-secondary">Batal</a>
        </form>
    </div>
</div>
@stop