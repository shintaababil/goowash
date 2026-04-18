@extends('adminlte::page')

@section('title', 'Data Service')

@section('content_header')
    <h1>Data Service</h1>
@stop

@section('content')
<div class="card">
    <div class="card-header">
        <h3 class="card-title">Daftar Service</h3>
        <div class="card-tools">
            <a href="{{ route('service.create') }}" class="btn btn-primary btn-sm">
                <i class="fas fa-plus"></i> Tambah Service
            </a>
        </div>
    </div>

    <div class="card-body pb-0">
        <form action="{{ route('service.index') }}" method="GET" class="mb-3">
            <div class="input-group">
                <input type="text" name="search" class="form-control"
                    placeholder="Cari nama layanan"
                    value="{{ request('search') }}">
                <div class="input-group-append">
                    <button class="btn btn-primary" type="submit">
                        <i class="fas fa-search"></i> Cari
                    </button>
                </div>
            </div>
        </form>

        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show">
                {{ session('success') }}
                <button type="button" class="close" data-dismiss="alert">
                    <span>&times;</span>
                </button>
            </div>
        @endif
    </div>

    <div class="card-body table-responsive p-0">
        <table class="table table-hover text-nowrap">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Layanan</th>
                    <th>Harga</th>
                    <th>Satuan</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($services as $key => $service)
                <tr>
                    <td>{{ $services->firstItem() + $key }}</td>
                    <td>{{ $service->nama_layanan }}</td>
                    <td>Rp {{ number_format($service->harga, 0, ',', '.') }}</td>
                    <td>{{ $service->satuan }}</td>
                    <td>
                        <a href="{{ route('service.show', $service->id) }}"
                            class="btn btn-info btn-sm" title="Lihat">
                            <i class="fas fa-eye"></i>
                        </a>

                        <a href="{{ route('service.edit', $service->id) }}"
                            class="btn btn-warning btn-sm" title="Edit">
                            <i class="fas fa-edit"></i>
                        </a>

                        <form action="{{ route('service.destroy', $service->id) }}"
                            method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-danger btn-sm"
                                onclick="return confirm('Yakin hapus data?')"
                                title="Hapus">
                                <i class="fas fa-trash"></i>
                            </button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="text-center">Data tidak ditemukan.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="card-footer clearfix">
        {!! $services->appends(request()->query())->links('pagination::bootstrap-4') !!}
    </div>
</div>
@stop