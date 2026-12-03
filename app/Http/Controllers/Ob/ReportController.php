<?php

namespace App\Http\Controllers\Ob;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\ObReport;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    // Daftar laporan milik OB yang sedang login
    public function index()
    {
        $reports = ObReport::with('category')
            ->where('user_id', auth()->id())
            ->latest()
            ->paginate(5);

        return view('ob.reports.index', ['reports' => $reports] + $this->stats());
    }

    // Form laporan (halaman awal OB setelah login)
    public function create()
    {
        return view('ob.reports.create', ['categories' => Category::all()] + $this->stats());
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'item_name'   => 'required|string|max:100',
            'category_id' => 'required|exists:categories,id',
            'color'       => 'required|string|max:50',
            'description' => 'required|string|max:1000',
            'location'    => 'required|string|max:150',
            'found_at'    => 'required|date',
            'photo'       => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ], [
            'required' => ':attribute wajib diisi.',
            'max' => [
                'string' => ':attribute maksimal :max karakter.',
                'file'   => ':attribute maksimal :max KB.',
            ],
            'image'    => ':attribute harus berupa gambar.',
            'mimes'    => ':attribute harus berformat :values.',
            'uploaded' => 'Unggahan :attribute gagal. Coba file yang lebih kecil.',
            'date'     => 'Format :attribute tidak valid.',
            'exists'   => ':attribute tidak valid.',
        ], [
            'item_name'   => 'Nama barang',
            'category_id' => 'Kategori',
            'color'       => 'Warna',
            'description' => 'Deskripsi',
            'location'    => 'Lokasi ditemukan',
            'found_at'    => 'Waktu ditemukan',
            'photo'       => 'Foto',
        ]);

        ObReport::create([
            'user_id'     => auth()->id(),
            'item_name'   => $data['item_name'],
            'category_id' => $data['category_id'],
            'color'       => $data['color'],
            'description' => $data['description'],
            'location'    => $data['location'],
            'found_at'    => $data['found_at'],
            'photo'       => $request->hasFile('photo') ? $request->file('photo')->store('reports', 'public') : null,
            'status'      => 'baru',
            'is_read'     => false,
        ]);

        return redirect()->route('ob.reports.index')
            ->with('success', 'Laporan berhasil dikirim. Security akan menerima notifikasi dan mencatat barangnya.');
    }

    private function stats(): array
    {
        $uid = auth()->id();

        return [
            'total'    => ObReport::where('user_id', $uid)->count(),
            'menunggu' => ObReport::where('user_id', $uid)->where('status', 'baru')->count(),
            'dicatat'  => ObReport::where('user_id', $uid)->where('status', 'dicatat')->count(),
        ];
    }
}