@extends('layouts.app')

@section('content')
<div class="card">
    <h2>Versi Cetak Laporan Inventaris</h2>
    <p>Gunakan tombol browser untuk mencetak halaman ini.</p>
    <button onclick="window.print()" class="button">Cetak</button>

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
                <tr><td colspan="5">Belum ada data.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
