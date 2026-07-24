<?php

namespace Database\Seeders;

use App\Models\Item;
use App\Models\Message;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $admin = User::firstOrCreate(
            ['email' => 'admin@inventory.test'],
            ['name' => 'Admin Inventra', 'password' => bcrypt('password')]
        );

        $items = [
            [
                'name' => 'Keyboard Mechanical',
                'sku' => 'INV-KBD-001',
                'quantity' => 18,
                'price' => 450000,
                'min_stock' => 5,
                'description' => 'Keyboard utama untuk paket komputer kantor.',
            ],
            [
                'name' => 'Mouse Wireless',
                'sku' => 'INV-MSE-002',
                'quantity' => 4,
                'price' => 125000,
                'min_stock' => 8,
                'description' => 'Stok mouse hampir habis dan perlu restock.',
            ],
            [
                'name' => 'Monitor LED 24 Inch',
                'sku' => 'INV-MON-003',
                'quantity' => 9,
                'price' => 1650000,
                'min_stock' => 3,
                'description' => 'Monitor display untuk kebutuhan workstation.',
            ],
            [
                'name' => 'Printer Thermal',
                'sku' => 'INV-PRN-004',
                'quantity' => 2,
                'price' => 780000,
                'min_stock' => 4,
                'description' => 'Dipakai untuk cetak label dan bukti transaksi.',
            ],
            [
                'name' => 'Kabel LAN Cat6',
                'sku' => 'INV-LAN-005',
                'quantity' => 35,
                'price' => 28000,
                'min_stock' => 12,
                'description' => 'Kabel jaringan untuk instalasi gudang.',
            ],
        ];

        foreach ($items as $item) {
            Item::updateOrCreate(['sku' => $item['sku']], $item);
        }

        $messages = [
            [
                'sender' => 'Tim Gudang',
                'message' => 'Mouse wireless dan printer thermal sudah masuk daftar restock minggu ini.',
                'is_read' => false,
            ],
            [
                'sender' => 'Admin Penjualan',
                'message' => 'Mohon cek nilai inventaris sebelum laporan sore dikirim.',
                'is_read' => true,
            ],
            [
                'sender' => 'Operasional',
                'message' => 'Barang fast-moving perlu diberi tanda prioritas di rak utama.',
                'is_read' => false,
            ],
        ];

        foreach ($messages as $message) {
            Message::firstOrCreate([
                'sender' => $message['sender'],
                'message' => $message['message'],
            ], $message);
        }

        $notifications = [
            [
                'message' => 'Mouse Wireless berada di bawah batas minimum stok.',
                'read_at' => null,
            ],
            [
                'message' => 'Printer Thermal perlu segera dipesan ulang.',
                'read_at' => null,
            ],
            [
                'message' => 'Laporan inventaris hari ini siap dicetak.',
                'read_at' => now(),
            ],
        ];

        foreach ($notifications as $notification) {
            DB::table('notifications')->updateOrInsert([
                'type' => 'inventory.seed.notification',
                'notifiable_type' => User::class,
                'notifiable_id' => $admin->id,
                'data' => json_encode(['message' => $notification['message']]),
            ], [
                'id' => (string) str()->uuid(),
                'read_at' => $notification['read_at'],
                'created_at' => now(),
            ]);
        }
    }
}
