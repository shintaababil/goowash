@extends('adminlte::page')

@section('title', 'Admin Dashboard')

@section('content_header')
    <h1>Admin Dashboard</h1>
@stop

@section('content')

<div class="row">

    <div class="col-md-6">
        <div class="small-box bg-info">
            <div class="inner">
                <h3>{{ \App\Models\Transaksi::count() }}</h3>
                <p>Total Transaksi</p>
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="small-box bg-success">
            <div class="inner">
                <h3>{{ \App\Models\Member::count() }}</h3>
                <p>Total Member</p>
            </div>
        </div>
    </div>

</div>

<div class="card mt-4">
    <div class="card-body">
        <h4>📊 Menu Admin</h4>
        <ul>
            <li>Kelola Transaksi</li>
            <li>Laporan Keuangan</li>
            <li>Data Service</li>
        </ul>
    </div>
</div>

@stop