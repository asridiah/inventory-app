<?php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Models\StockTransaction;
use App\Notifications\LowStockNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Str;
use App\Models\User;

class InventoryController extends Controller
{
    public function index()
    {
        return view('inventory.index', [
            'items' => Item::orderBy('name')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'sku' => 'required|string|max:100|unique:items,sku',
            'quantity' => 'required|integer|min:0',
            'price' => 'required|numeric|min:0',
            'min_stock' => 'required|integer|min:0',
            'description' => 'nullable|string',
        ]);

        $item = Item::create($data);
        StockTransaction::create([
            'item_id' => $item->id,
            'type' => 'in',
            'quantity' => $item->quantity,
            'note' => 'Pencatatan awal stok',
        ]);

        $this->checkLowStock($item);

        return redirect()->route('inventory.index')->with('success', 'Item berhasil ditambahkan.');
    }

    public function update(Request $request, Item $inventory)
    {
        $data = $request->validate([
            'quantity' => 'required|integer|min:0',
            'price' => 'required|numeric|min:0',
            'min_stock' => 'required|integer|min:0',
            'description' => 'nullable|string',
        ]);

        $change = $data['quantity'] - $inventory->quantity;
        $inventory->update($data);

        if ($change !== 0) {
            StockTransaction::create([
                'item_id' => $inventory->id,
                'type' => $change > 0 ? 'in' : 'out',
                'quantity' => abs($change),
                'note' => 'Perubahan stok manual melalui pencatatan',
            ]);
        }

        $this->checkLowStock($inventory);

        return redirect()->route('inventory.index')->with('success', 'Item berhasil diperbarui.');
    }

    public function destroy(Item $inventory)
    {
        $inventory->delete();

        return redirect()->route('inventory.index')->with('success', 'Item berhasil dihapus.');
    }

    protected function checkLowStock(Item $item): void
    {
        if ($item->quantity <= $item->min_stock) {
            $admin = User::firstOrCreate(
                ['email' => 'admin@example.com'],
                ['name' => 'Administrator', 'password' => bcrypt('password')]
            );

            $admin->notify(new LowStockNotification($item->name, $item->quantity, $item->min_stock));
            Notification::route('mail', config('mail.from.address'))
                ->notify(new LowStockNotification($item->name, $item->quantity, $item->min_stock));
        }
    }
}
