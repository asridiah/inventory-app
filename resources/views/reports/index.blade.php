@extends('layouts.app')

@section('content')
<div class="card">
    <h2>Laporan Inventaris</h2>
    <p>Ringkasan stok dan nilai total inventaris.</p>

    <div class="grid grid-2">
        <div class="card">
            <h3>Total Item</h3>
            <p>{{ $summary['total_items'] }}</p>
        </div>
        <div class="card">
            <h3>Total Stok</h3>
            <p>{{ $summary['total_stock'] }}</p>
        </div>
        <div class="card">
            <h3>Total Nilai</h3>
            <p>Rp {{ number_format($summary['total_value'], 2, ',', '.') }}</p>
        </div>
        <div class="card">
            <h3>Cetak Laporan</h3>
            <a href="{{ route('reports.print') }}" class="button">Cetak / Print</a>
        </div>
    </div>

    <table>
        <thead>
            <tr>
                <th>Nama</th>
                <th>SKU</th>
                <th>Stok</th>
                <th>Harga</th>
                <th>Nilai</th>
            </tr>
        </thead>
        <tbody>
            @forelse($items as $item)
                <tr>
                    <td>{{ $item->name }}</td>
                    <td>{{ $item->sku }}</td>
                    <td>{{ $item->quantity }}</td>
                    <td>Rp {{ number_format($item->price, 2, ',', '.') }}</td>
                    <td>Rp {{ number_format($item->price * $item->quantity, 2, ',', '.') }}</td>
                </tr>
            @empty
                <tr><td colspan="5">Belum ada data inventaris.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
