<?php

namespace App\Http\Controllers;

use App\Models\Item;
use Illuminate\Http\Request;

class CatalogController extends Controller
{
    // Katalog sekarang menjadi bagian dari beranda
    public function index(Request $request)
    {
        return redirect(route('home', $request->query()) . '#katalog');
    }

    public function show(Item $item)
    {
        $item->load(['category', 'storageLocation']);
        return view('catalog.show', compact('item'));
    }
}