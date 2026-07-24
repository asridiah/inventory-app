@extends('layouts.app')

@section('content')
<div class="card">
    <h2>Daftar Notifikasi</h2>
    <p>Notifikasi terkait stok rendah dan sistem.</p>

    <table>
        <thead>
            <tr>
                <th>Waktu</th>
                <th>Pesan</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($notifications as $notification)
                <tr>
                    <td>{{ $notification->created_at->format('d-m-Y H:i') }}</td>
                    <td>{{ data_get($notification->data, 'message') ?? $notification->type }}</td>
                    <td>{{ $notification->read_at ? 'Dibaca' : 'Belum dibaca' }}</td>
                    <td>
                        @if(!$notification->read_at)
                            <form method="POST" action="{{ route('notifications.read', $notification->id) }}">
                                @csrf
                                @method('PATCH')
                                <button class="button small" type="submit">Tandai Dibaca</button>
                            </form>
                        @endif
                    </td>
                </tr>
            @empty
                <tr><td colspan="4">Belum ada notifikasi.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
