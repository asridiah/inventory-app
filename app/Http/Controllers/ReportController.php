<?php

namespace App\Http\Controllers;

use App\Models\Item;

class ReportController extends Controller
{
    public function index()
    {
        $items = Item::orderBy('name')->get();
        $summary = [
            'total_items' => $items->count(),
            'total_stock' => $items->sum('quantity'),
            'total_value' => $items->sum(fn($item) => $item->quantity * $item->price),
        ];

        return view('reports.index', compact('items', 'summary'));
    }

    public function print()
    {
        $items = Item::orderBy('name')->get();

        return view('reports.print', compact('items'));
    }
}
