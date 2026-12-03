<?php

namespace App\Http\Controllers\Security;

use App\Http\Controllers\Controller;
use App\Models\Item;
use App\Models\Pickup;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PickupController extends Controller
{
    // Riwayat pengambilan
    public function index(Request $request)
    {
        $pickups = Pickup::with(['item', 'verifier'])
            ->when($request->q, function ($query, $v) {
                $query->where(function ($w) use ($v) {
                    $w->where('taker_name', 'like', "%$v%")
                      ->orWhere('taker_identity', 'like', "%$v%")
                      ->orWhereHas('item', fn($i) => $i->where('name', 'like', "%$v%"));
                });
            })
            ->when($request->dari, fn($q, $v) => $q->whereDate('picked_at', '>=', $v))
            ->when($request->sampai, fn($q, $v) => $q->whereDate('picked_at', '<=', $v))
            ->orderBy('picked_at', $request->sort === 'terlama' ? 'asc' : 'desc')
            ->paginate(5)
            ->withQueryString();

        return view('security.pickups.index', [
            'pickups'      => $pickups,
            'total'        => Pickup::count(),
            'bulanIni'     => Pickup::whereYear('picked_at', now()->year)
                                    ->whereMonth('picked_at', now()->month)->count(),
            'belumDiambil' => Item::where('status', 'belum_diambil')->count(),
        ]);
    }

    // Form pencatatan pengambilan
    public function create(Item $item)
    {
        if ($item->status === 'sudah_diambil') {
            return redirect()->route('security.pickups.index')
                ->with('error', 'Barang ini sudah tercatat diambil.');
        }

        $item->load(['category', 'storageLocation']);
        return view('security.pickups.create', compact('item'));
    }

    // Simpan pengambilan + ubah status barang dalam satu proses
    public function store(Request $request, Item $item)
    {
        $data = $request->validate([
            'taker_name'     => 'required|string|max:100',
            'taker_identity' => ['required', 'string', 'max:30', 'regex:/^[0-9+\-\s]+$/'],
            'notes'          => 'nullable|string|max:500',
            'photo'          => 'required|image|mimes:jpg,jpeg,png,webp|max:2048',
        ], [
            'required' => ':attribute wajib diisi.',
            'max' => [
                'string' => ':attribute maksimal :max karakter.',
                'file'   => ':attribute maksimal :max KB.',
            ],
            'image'    => ':attribute harus berupa gambar.',
            'mimes'    => ':attribute harus berformat :values.',
            'uploaded' => 'Unggahan :attribute gagal. Coba file yang lebih kecil.',
            'taker_identity.regex' => 'NIM atau nomor HP hanya boleh berisi angka, spasi, tanda + atau -.',
        ], [
            'taker_name'     => 'Nama pengambil',
            'taker_identity' => 'NIM atau nomor HP',
            'notes'          => 'Catatan',
            'photo'          => 'Foto serah terima',
        ]);

        $saved = DB::transaction(function () use ($request, $item, $data) {
            // Kunci baris barang agar tidak tercatat dua kali
            $fresh = Item::whereKey($item->id)->lockForUpdate()->firstOrFail();

            if ($fresh->status === 'sudah_diambil') {
                return false;
            }

            Pickup::create([
                'item_id'        => $fresh->id,
                'taker_name'     => $data['taker_name'],
                'taker_identity' => $data['taker_identity'],
                'notes'          => $data['notes'] ?? null,
                'photo'          => $request->file('photo')->store('pickups', 'public'),
                'verified_by'    => auth()->id(),
                'picked_at'      => now(),
            ]);

            $fresh->update(['status' => 'sudah_diambil']);

            return true;
        });

        if (! $saved) {
            return redirect()->route('security.pickups.index')
                ->with('error', 'Barang ini sudah tercatat diambil.');
        }

        return redirect()->route('security.pickups.index')
            ->with('success', 'Pengambilan barang berhasil dicatat. Status barang kini Sudah Diambil.');
    }
}