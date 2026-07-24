<?php

namespace App\Http\Controllers;

use App\Models\Message;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Notification;
use App\Models\User;
use App\Notifications\LowStockNotification;

class CommunicationController extends Controller
{
    public function index()
    {
        return view('communications.index', [
            'messages' => Message::orderBy('created_at', 'desc')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'sender' => 'required|string|max:255',
            'message' => 'required|string|max:1000',
        ]);

        Message::create($data);

        return redirect()->route('communications.index')->with('success', 'Pesan berhasil dikirim.');
    }

    public function notifications()
    {
        $user = User::firstOrCreate(
            ['email' => 'admin@example.com'],
            ['name' => 'Administrator', 'password' => bcrypt('password')]
        );

        return view('notifications.index', [
            'notifications' => $user->notifications()->latest()->get(),
        ]);
    }

    public function markAsRead($id)
    {
        $user = User::firstOrCreate(
            ['email' => 'admin@example.com'],
            ['name' => 'Administrator', 'password' => bcrypt('password')]
        );

        $notification = $user->notifications()->where('id', $id)->first();
        if ($notification) {
            $notification->markAsRead();
        }

        return redirect()->route('notifications.index');
    }
}
