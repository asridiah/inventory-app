@extends('layouts.app')

@section('content')
<div class="card">
    <h2>Notif & Komunikasi</h2>
    <p>Kirim pesan tim dan kelola komunikasi internal.</p>

    <form method="POST" action="{{ route('communications.store') }}">
        @csrf
        <div class="grid grid-2">
            <div>
                <label>Pengirim</label>
                <input type="text" name="sender" value="{{ old('sender') }}" required>
            </div>
            <div>
                <label>Pesan</label>
                <textarea name="message" rows="4" required>{{ old('message') }}</textarea>
            </div>
        </div>
        <button type="submit" class="button">Kirim Pesan</button>
    </form>
</div>

<div class="card">
    <h2>Riwayat Pesan</h2>
    <table>
        <thead>
            <tr>
                <th>Waktu</th>
                <th>Pengirim</th>
                <th>Pesan</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse($messages as $message)
                <tr>
                    <td>{{ $message->created_at->format('d-m-Y H:i') }}</td>
                    <td>{{ $message->sender }}</td>
                    <td>{{ $message->message }}</td>
                    <td>{{ $message->is_read ? 'Dibaca' : 'Belum dibaca' }}</td>
                </tr>
            @empty
                <tr><td colspan="4">Belum ada pesan.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
