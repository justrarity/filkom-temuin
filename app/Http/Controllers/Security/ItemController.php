<?php

namespace App\Http\Controllers\Security;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Item;
use App\Models\Reporter;
use App\Models\StorageLocation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class ItemController extends Controller
{
    public function index(Request $request)
    {
        $items = Item::with(['category', 'storageLocation'])
            ->when($request->q, function ($query, $v) {
                $query->where(function ($w) use ($v) {
                    $w->where('name', 'like', "%$v%")
                      ->orWhere('color', 'like', "%$v%")
                      ->orWhere('found_location', 'like', "%$v%");
                });
            })
            ->when($request->category, fn($q, $v) => $q->where('category_id', $v))
            ->when($request->status, fn($q, $v) => $q->where('status', $v))
            ->orderBy('found_at', $request->sort === 'terlama' ? 'asc' : 'desc')
            ->paginate(5)
            ->withQueryString();

        return view('security.items.index', [
            'items'      => $items,
            'categories' => Category::all(),
            'total'      => Item::count(),
            'belum'      => Item::where('status', 'belum_diambil')->count(),
            'sudah'      => Item::where('status', 'sudah_diambil')->count(),
        ]);
    }

    public function create()
    {
        return view('security.items.create', $this->formData());
    }

    public function store(Request $request)
    {
        $data = $request->validate($this->rules(), $this->messages(), $this->attributes());

        DB::transaction(function () use ($request, $data) {
            $reporter = Reporter::create([
                'name'  => $data['reporter_name'],
                'phone' => $data['reporter_phone'],
                'type'  => $data['reporter_type'],
            ]);

            $photo = $request->hasFile('photo')
                ? $request->file('photo')->store('items', 'public')
                : null;

            Item::create([
                'name'                => $data['name'],
                'category_id'         => $data['category_id'],
                'color'               => $data['color'],
                'description'         => $data['description'] ?? null,
                'special_features'    => $data['special_features'] ?? null,
                'found_location'      => $data['found_location'],
                'found_at'            => $data['found_at'],
                'storage_location_id' => $data['storage_location_id'],
                'photo'               => $photo,
                'reporter_id'         => $reporter->id,
                'status'              => 'belum_diambil',
                'created_by'          => auth()->id(),
            ]);
        });

        return redirect()->route('security.items.index')
            ->with('success', 'Barang temuan berhasil disimpan.');
    }

    public function show(Item $item)
    {
        $item->load(['category', 'storageLocation', 'reporter']);
        return view('security.items.show', compact('item'));
    }

    public function edit(Item $item)
    {
        $item->load('reporter');
        return view('security.items.edit', $this->formData() + ['item' => $item]);
    }

    public function update(Request $request, Item $item)
    {
        $data = $request->validate($this->rules(), $this->messages(), $this->attributes());

        DB::transaction(function () use ($request, $data, $item) {
            $reporterData = [
                'name'  => $data['reporter_name'],
                'phone' => $data['reporter_phone'],
                'type'  => $data['reporter_type'],
            ];

            $reporterId = $item->reporter_id;
            if ($item->reporter) {
                $item->reporter->update($reporterData);
            } else {
                $reporterId = Reporter::create($reporterData)->id;
            }

            $photo = $item->photo;
            if ($request->hasFile('photo')) {
                if ($photo) {
                    Storage::disk('public')->delete($photo);
                }
                $photo = $request->file('photo')->store('items', 'public');
            }

            $item->update([
                'name'                => $data['name'],
                'category_id'         => $data['category_id'],
                'color'               => $data['color'],
                'description'         => $data['description'] ?? null,
                'special_features'    => $data['special_features'] ?? null,
                'found_location'      => $data['found_location'],
                'found_at'            => $data['found_at'],
                'storage_location_id' => $data['storage_location_id'],
                'photo'               => $photo,
                'reporter_id'         => $reporterId,
            ]);
        });

        return redirect()->route('security.items.index')
            ->with('success', 'Data barang berhasil diperbarui.');
    }

    public function destroy(Item $item)
    {
        // Barang yang sudah diambil tidak dihapus agar riwayat pengambilan tetap utuh
        if ($item->status === 'sudah_diambil') {
            return back()->with('error', 'Barang yang sudah diambil tidak dapat dihapus karena tercatat di riwayat pengambilan.');
        }

        if ($item->photo) {
            Storage::disk('public')->delete($item->photo);
        }
        $item->delete();

        return redirect()->route('security.items.index')
            ->with('success', 'Data barang berhasil dihapus.');
    }

    private function formData(): array
    {
        return [
            'categories' => Category::all(),
            'locations'  => StorageLocation::all(),
        ];
    }

    private function rules(): array
    {
        return [
            'name'                => 'required|string|max:100',
            'category_id'         => 'required|exists:categories,id',
            'color'               => 'required|string|max:50',
            'description'         => 'nullable|string|max:1000',
            'special_features'    => 'nullable|string|max:1000',
            'found_location'      => 'required|string|max:150',
            'found_at'            => 'required|date',
            'storage_location_id' => 'required|exists:storage_locations,id',
            'photo'               => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'reporter_name'       => 'required|string|max:100',
            'reporter_phone'      => ['required', 'string', 'max:20', 'regex:/^[0-9+\-\s]+$/'],
            'reporter_type'       => 'required|in:mahasiswa,umum,ob',
        ];
    }

    private function messages(): array
    {
        return [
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
            'in'       => ':attribute tidak valid.',
            'reporter_phone.regex' => 'Nomor HP hanya boleh berisi angka, spasi, tanda + atau -.',
        ];
    }

    private function attributes(): array
    {
        return [
            'name'                => 'Nama barang',
            'category_id'         => 'Kategori',
            'color'               => 'Warna',
            'description'         => 'Deskripsi',
            'special_features'    => 'Ciri-ciri khusus',
            'found_location'      => 'Lokasi ditemukan',
            'found_at'            => 'Waktu ditemukan',
            'storage_location_id' => 'Lokasi penyimpanan',
            'photo'               => 'Foto',
            'reporter_name'       => 'Nama pelapor',
            'reporter_phone'      => 'Nomor HP',
            'reporter_type'       => 'Kategori pelapor',
        ];
    }
}