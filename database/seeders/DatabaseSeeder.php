<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Item;
use App\Models\Pickup;
use App\Models\Reporter;
use App\Models\StorageLocation;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $security = User::create([
            'name'     => 'Security FILKOM',
            'email'    => 'security@filkom.test',
            'password' => Hash::make('password'),
            'role'     => 'security',
        ]);

        User::create([
            'name'     => 'Petugas Kebersihan',
            'email'    => 'ob@filkom.test',
            'password' => Hash::make('password'),
            'role'     => 'pelapor',
        ]);

        $cats = [];
        foreach (['Elektronik', 'Aksesori', 'Alat Tulis', 'Dokumen', 'Pakaian', 'Barang Pribadi', 'Lainnya'] as $c) {
            $cats[$c] = Category::create(['name' => $c]);
        }

        // Lokasi penyimpanan
        $lobby = StorageLocation::create([
            'name'        => 'Lobby Gedung F',
            'description' => 'Dijaga Security. Barang dari ruang OB dipindahkan ke sini jika belum diambil sampai OB pulang.',
        ]);

        $ruangOb = [];
        foreach ([2, 3, 4] as $lantai) { // sesuaikan dengan lantai yang punya ruang OB
            $ruangOb[$lantai] = StorageLocation::create([
                'name'        => "Ruang OB (Lantai $lantai Gedung F)",
                'description' => 'Penyimpanan sementara untuk barang yang ditemukan OB pada hari yang sama.',
            ]);
        }

        // Data contoh (hanya untuk demo, boleh dihapus nanti)
        $mhs = Reporter::create(['name' => 'Contoh Mahasiswa', 'phone' => '081200000001', 'type' => 'mahasiswa']);
        $ob  = Reporter::create(['name' => 'Petugas Kebersihan', 'phone' => '081200000002', 'type' => 'ob']);

        $data = [
            ['Botol minum (tumbler)', 'Barang Pribadi', 'Biru tua',   'Koridor Lantai 2 Gedung F', 1, $lobby,        $mhs, 'belum_diambil',
                'Tumbler dengan stiker kecil di bagian bawah.'],
            ['Charger laptop',        'Elektronik',     'Hitam',      'Ruang Kelas F2.3',          0, $ruangOb[2],   $ob,  'belum_diambil',
                'Kabel ada bekas lilitan selotip.'],
            ['Kotak pensil',          'Alat Tulis',     'Merah muda', 'Kantin FILKOM',             2, $lobby,        $mhs, 'belum_diambil',
                'Berisi pulpen dan penggaris, ada gantungan kunci kucing.'],
            ['Jaket',                 'Pakaian',        'Abu-abu',    'Lobby Gedung F',            3, $lobby,        $mhs, 'belum_diambil',
                'Ukuran L, ada tulisan nama di bagian label.'],
            ['Earphone nirkabel',     'Elektronik',     'Putih',      'Perpustakaan FILKOM',       5, $lobby,        $mhs, 'sudah_diambil',
                'Casing retak di sisi kiri.'],
            ['Map berkas',            'Dokumen',        'Kuning',     'Ruang Kelas F4.1',          1, $lobby,        $ob,  'belum_diambil',
                'Berisi lembar tugas, nama pemilik tertera di halaman pertama.'],
        ];

        foreach ($data as [$name, $cat, $color, $place, $daysAgo, $storage, $reporter, $status, $special]) {
            $item = Item::create([
                'name'                => $name,
                'category_id'         => $cats[$cat]->id,
                'color'               => $color,
                'description'         => $name . ' ditemukan di ' . $place . '.',
                'special_features'    => $special,
                'found_location'      => $place,
                'found_at'            => now()->subDays($daysAgo)->setTime(10, 30),
                'storage_location_id' => $storage->id,
                'reporter_id'         => $reporter->id,
                'status'              => $status,
                'created_by'          => $security->id,
            ]);

            if ($status === 'sudah_diambil') {
                Pickup::create([
                    'item_id'        => $item->id,
                    'taker_name'     => 'Contoh Pemilik',
                    'taker_identity' => '081200000003',
                    'notes'          => 'Data contoh.',
                    'verified_by'    => $security->id,
                    'picked_at'      => now(),
                ]);
            }
        }
    }
}