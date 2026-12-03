<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Item;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index(Request $request)
    {
        $items = Item::with(['category', 'storageLocation'])
            ->when($request->q, fn($q, $v) => $q->where('name', 'like', "%$v%"))
            ->when($request->category, fn($q, $v) => $q->where('category_id', $v))
            ->when($request->status, fn($q, $v) => $q->where('status', $v))
            // Barang yang sudah diambil selalu di bagian bawah
            ->orderByRaw("CASE WHEN status = 'sudah_diambil' THEN 1 ELSE 0 END")
            ->orderBy('found_at', $request->sort === 'terlama' ? 'asc' : 'desc')
            ->paginate(5)
            ->withQueryString()
            ->fragment('katalog'); // link halaman tetap mengarah ke bagian katalog

        return view('home', [
            'totalFound'    => Item::count(),
            'totalReturned' => Item::where('status', 'sudah_diambil')->count(),
            'items'         => $items,
            'categories'    => Category::all(),
        ]);
    }
}