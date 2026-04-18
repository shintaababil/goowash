<h1>Laporan Transaksi</h1>

<table border="1" cellpadding="10">
    <tr>
        <th>No</th>
        <th>Layanan</th>
        <th>Qty</th>
        <th>Total Harga</th>
        <th>Tanggal</th>
    </tr>

    @foreach($transaksis as $key => $trx)
    <tr>
        <td>{{ $key + 1 }}</td>
        <td>{{ $trx->service->nama_layanan }}</td>
        <td>{{ $trx->qty }}</td>
        <td>{{ $trx->total_harga }}</td>
        <td>{{ $trx->created_at->format('d-m-Y') }}</td>
    </tr>
    @endforeach
</table>

<h3>Total Pendapatan: {{ $totalPendapatan }}</h3>

{{ $transaksis->links() }}