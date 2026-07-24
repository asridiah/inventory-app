@extends('layouts.app')

@section('page_title', 'Dashboard Inventaris')

@section('content')
@php
    $totalItems = $items->count();
    $totalStock = $items->sum('quantity');
    $lowStockItems = $items->filter(fn ($item) => $item->quantity <= $item->min_stock);
    $totalValue = $items->sum(fn ($item) => $item->quantity * $item->price);
    $latestItems = $items->sortByDesc('updated_at')->take(5);
@endphp

<div class="grid grid-3">
    <div class="card stat-card">
        <h5>Total Barang</h5>
        <h2>{{ $totalItems }}</h2>
        <strong>Data produk aktif</strong>
    </div>

    <div class="card stat-card">
        <h5>Total Stok</h5>
        <h2>{{ $totalStock }}</h2>
        <strong>Unit siap dikelola</strong>
    </div>

    <div class="card stat-card">
        <h5>Nilai Inventaris</h5>
        <h2>Rp {{ number_format($totalValue, 0, ',', '.') }}</h2>
        <strong>Estimasi nilai barang</strong>
    </div>
</div>

<div class="grid grid-2" style="margin-top: 22px;">
    <div class="card stat-card">
        <h5>Pendapatan Potensial</h5>
        <h2>Rp {{ number_format($totalValue * 1.18, 0, ',', '.') }}</h2>
        <strong>Simulasi margin 18%</strong>
    </div>

    <div class="card stat-card warning">
        <h5>Stok Rendah</h5>
        <h2>{{ $lowStockItems->count() }}</h2>
        <strong>Perlu dicek ulang</strong>
    </div>
</div>

<div class="section-grid">
    <section class="card card-pad">
        <div class="section-title">
            <h2>Barang Stok Rendah</h2>
            <a href="#inventory-table">Lihat semua</a>
        </div>

        <table>
            <thead>
                <tr>
                    <th>Barang</th>
                    <th>SKU</th>
                    <th>Stok</th>
                    <th>Minimum</th>
                </tr>
            </thead>
            <tbody>
                @forelse($lowStockItems->take(5) as $item)
                    <tr>
                        <td><strong>{{ $item->name }}</strong></td>
                        <td>{{ $item->sku }}</td>
                        <td>{{ $item->quantity }}</td>
                        <td>{{ $item->min_stock }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4">Semua stok masih aman.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </section>

    <section class="card card-pad">
        <div class="section-title">
            <h2>Aktivitas Terbaru</h2>
            <a href="{{ route('reports.index') }}">Laporan</a>
        </div>

        <table>
            <thead>
                <tr>
                    <th>Barang</th>
                    <th>Status</th>
                    <th>Nilai</th>
                </tr>
            </thead>
            <tbody>
                @forelse($latestItems as $item)
                    <tr>
                        <td><strong>{{ $item->name }}</strong></td>
                        <td>
                            @if($item->quantity <= $item->min_stock)
                                <span class="badge-danger">Rendah</span>
                            @else
                                <span class="badge-success">Aman</span>
                            @endif
                        </td>
                        <td>Rp {{ number_format($item->quantity * $item->price, 0, ',', '.') }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="3">Belum ada aktivitas barang.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </section>
</div>

<section class="card card-pad" id="inventory-table" style="margin-top: 24px;">
    <div class="section-title">
        <div>
            <h2>Data Barang</h2>
            <p style="color:#64748b;margin-top:6px;">Kelola seluruh barang, stok, harga, dan batas minimum inventaris.</p>
        </div>

        <button type="button" class="button" onclick="document.getElementById('formItem').style.display='block'">
            Tambah barang
        </button>
    </div>

    <div id="formItem" style="display:none; margin-bottom:24px;">
        <form method="POST" action="{{ route('inventory.store') }}">
            @csrf

            <div class="grid grid-2">
                <div>
                    <label>Nama Barang</label>
                    <input type="text" name="name" value="{{ old('name') }}" required>
                </div>

                <div>
                    <label>SKU</label>
                    <input type="text" name="sku" value="{{ old('sku') }}" required>
                </div>

                <div>
                    <label>Jumlah Stok</label>
                    <input type="number" name="quantity" value="{{ old('quantity') }}" required>
                </div>

                <div>
                    <label>Harga</label>
                    <input type="number" step="0.01" name="price" value="{{ old('price') }}" required>
                </div>

                <div>
                    <label>Minimum Stok</label>
                    <input type="number" name="min_stock" value="{{ old('min_stock') }}" required>
                </div>

                <div>
                    <label>Deskripsi</label>
                    <textarea name="description">{{ old('description') }}</textarea>
                </div>
            </div>

            <button type="submit" class="button" style="margin-top:18px;">Simpan barang</button>
        </form>
    </div>

    <table>
        <thead>
            <tr>
                <th>Item</th>
                <th>SKU</th>
                <th>Stok</th>
                <th>Harga</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>

        <tbody>
            @forelse($items as $item)
                <tr>
                    <td>
                        <strong>{{ $item->name }}</strong><br>
                        <small style="color:#64748b;">{{ $item->description ?: 'Tanpa deskripsi' }}</small>
                    </td>
                    <td>{{ $item->sku }}</td>
                    <td>{{ $item->quantity }}</td>
                    <td>Rp {{ number_format($item->price, 0, ',', '.') }}</td>
                    <td>
                        @if($item->quantity <= $item->min_stock)
                            <span class="badge-danger">Stok rendah</span>
                        @else
                            <span class="badge-success">Tersedia</span>
                        @endif
                    </td>
                    <td>
                        <form method="POST" action="{{ route('inventory.destroy', $item) }}" style="display:inline">
                            @csrf
                            @method('DELETE')
                            <button class="delete-btn" type="submit">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" style="text-align:center;">Belum ada data inventory.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</section>
@endsection
