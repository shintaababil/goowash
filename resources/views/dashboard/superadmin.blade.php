@extends('adminlte::page')

@section('title', 'Super Admin Dashboard')

@section('content_header')
    <h1>Super Admin Dashboard</h1>
@stop

@section('content')

<div class="row">

    <div class="col-md-4">
        <div class="small-box bg-primary">
            <div class="inner">
                <h3>{{ \App\Models\User::count() }}</h3>
                <p>Total User</p>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="small-box bg-success">
            <div class="inner">
                <h3>{{ \App\Models\Transaksi::count() }}</h3>
                <p>Total Transaksi</p>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="small-box bg-warning">
            <div class="inner">
                <h3>{{ \App\Models\Customer::count() }}</h3>
                <p>Total Customer</p>
            </div>
        </div>
    </div>

</div>

<div class="card mt-4">
    <div class="card-header bg-danger text-white">
        <h5 class="mb-0">🛠 Menu Super Admin</h5>
    </div>
    <div class="card-body">
        <div class="row">

            <div class="col-md-4 mb-3">
                <a href="{{ route('user.index') }}" class="btn btn-danger btn-block">
                    👤 Kelola User
                </a>
            </div>

            <div class="col-md-4 mb-3">
                <a href="{{ route('customer.index') }}" class="btn btn-warning btn-block">
                    🧑 Kelola Customer
                </a>
            </div>

            <div class="col-md-4 mb-3">
                <a href="{{ route('service.index') }}" class="btn btn-info btn-block">
                    🧺 Kelola Service
                </a>
            </div>

            <div class="col-md-4 mb-3">
                <a href="{{ route('transaksi.index') }}" class="btn btn-success btn-block">
                    📦 Kelola Transaksi
                </a>
            </div>

            <div class="col-md-4 mb-3">
                <a href="{{ route('member.index') }}" class="btn btn-primary btn-block">
                    🏅 Kelola Member
                </a>
            </div>

            <div class="col-md-4 mb-3">
                <a href="{{ route('laporan.index') }}" class="btn btn-secondary btn-block">
                    📊 Laporan
                </a>
            </div>

        </div>
    </div>
</div>

@stop