<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Item;
use App\Models\ObReport;
use App\Models\Pickup;
use App\Models\Reporter;
use App\Models\StorageLocation;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    private const PENGAMBIL = [
        'Rizky Pratama', 'Nabila Putri', 'Dimas Anggara', 'Salsabila Nur',
        'Fajar Ramadhan', 'Aulia Rahma', 'Bagas Saputra',
    ];

    private int $no = 0;

    public function run(): void
    {
        $security = User::create([
            'name'     => 'Security FILKOM',
            'email'    => 'security@filkom.test',
            'password' => Hash::make('password'),
            'role'     => 'security',
        ]);

        $obUser = User::create([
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
            'description' => 'Pos Security Gedung F.',
        ]);

        $ruangOb = [];
        foreach ([2, 3, 4] as $lantai) { // sesuaikan dengan lantai yang punya ruang OB
            $ruangOb[$lantai] = StorageLocation::create([
                'name'        => "Ruang OB (Lantai $lantai Gedung F)",
                'description' => "Ruang OB lantai $lantai Gedung F.",
            ]);
        }

        // ===== Data contoh (hanya untuk demo, boleh dihapus nanti) =====
        $mhs  = Reporter::create(['name' => 'Contoh Mahasiswa',    'phone' => '081200000001', 'type' => 'mahasiswa']);
        $ob   = Reporter::create(['name' => 'Petugas Kebersihan',  'phone' => '081200000002', 'type' => 'ob']);
        $umum = Reporter::create(['name' => 'Contoh Pengunjung',   'phone' => '081200000004', 'type' => 'umum']);

        // Barang terbaru. Aturan penyimpanan pada data:
        //  - Mahasiswa/umum menyerahkan ke Security   -> Lobby Gedung F
        //  - OB, ditemukan hari ini                   -> Ruang OB lantai terkait
        //  - OB, sudah lewat hari dan belum diambil   -> dipindahkan ke Lobby Gedung F
        // [nama, kategori, warna, ditemukan di, berapa hari lalu, lokasi simpan, pelapor, ciri khusus, dari laporan OB?, sudah diambil?]
        $terbaru = [
            ['Charger laptop',        'Elektronik',     'Hitam',      'Ruang Kelas F2.3',          0, $ruangOb[2], $ob,  'Kabel ada bekas lilitan selotip.',                          true,  false],
            ['Buku catatan',          'Alat Tulis',     'Hijau',      'Ruang Kelas F3.2',          0, $ruangOb[3], $ob,  'Sampul bergambar kucing, ada nama di halaman pertama.',      true,  false],
            ['Botol minum (tumbler)', 'Barang Pribadi', 'Biru tua',   'Koridor Lantai 2 Gedung F', 1, $lobby,      $mhs, 'Tumbler dengan stiker kecil di bagian bawah.',               false, false],
            ['Map berkas',            'Dokumen',        'Kuning',     'Ruang Kelas F4.1',          1, $lobby,      $ob,  'Berisi lembar tugas, nama pemilik tertera di halaman pertama.', true, false],
            ['Kotak pensil',          'Alat Tulis',     'Merah muda', 'Kantin FILKOM',             2, $lobby,      $mhs, 'Berisi pulpen dan penggaris, ada gantungan kunci kucing.',   false, false],
            ['Jaket',                 'Pakaian',        'Abu-abu',    'Lobby Gedung F',            3, $lobby,      $mhs, 'Ukuran L, ada tulisan nama di bagian label.',                false, false],
            ['Earphone nirkabel',     'Elektronik',     'Putih',      'Perpustakaan FILKOM',       5, $lobby,      $mhs, 'Casing retak di sisi kiri.',                                 false, true],
        ];

        foreach ($terbaru as [$name, $cat, $color, $place, $daysAgo, $storage, $reporter, $special, $dariOb, $diambil]) {
            $this->buat(
                $security, $obUser, $cats[$cat], $name, $color, $place,
                now()->subDays($daysAgo)->setTime(10, 30),
                $storage, $reporter, $special, $dariOb,
                $diambil ? now() : null
            );
        }

        // Riwayat bulan-bulan sebelumnya (untuk grafik dan laporan bulanan)
        // [nama, kategori, warna, ditemukan di, berapa bulan lalu, tanggal, pelapor, ciri khusus, dari laporan OB?, hari sampai diambil (null = belum)]
        $riwayat = [
            ['Dompet kulit',      'Barang Pribadi', 'Cokelat',     'Kantin FILKOM',             1, 26, $mhs,  'Ada kartu ATM di dalam lipatan.',          false, 3],
            ['Laptop ASUS',       'Elektronik',     'Abu-abu',     'Ruang Kelas F3.1',          1, 20, $ob,   'Stiker logo komunitas di bagian atas.',    true,  2],
            ['Kunci motor',       'Aksesori',       'Hitam',       'Parkiran FILKOM',           1, 14, $mhs,  'Gantungan kunci berbentuk bola.',          false, null],
            ['Payung lipat',      'Barang Pribadi', 'Biru',        'Lobby Gedung F',            1, 6,  $umum, 'Gagang patah di bagian bawah.',            false, 4],
            ['Kalkulator ilmiah', 'Alat Tulis',     'Hitam',       'Ruang Kelas F2.1',          2, 28, $ob,   'Tutup belakang retak.',                    true,  1],
            ['Jam tangan',        'Aksesori',       'Perak',       'Toilet Lantai 2 Gedung F',  2, 17, $mhs,  'Tali jam diganti dengan tali karet.',      false, 6],
            ['Tas ransel',        'Barang Pribadi', 'Hitam',       'Perpustakaan FILKOM',       2, 9,  $mhs,  'Resleting kantong depan rusak.',           false, 2],
            ['Flashdisk',         'Elektronik',     'Merah',       'Lab Komputer F4.2',         3, 25, $ob,   'Tutup diikat tali kecil.',                 true,  3],
            ['Buku tugas',        'Dokumen',        'Kuning',      'Ruang Kelas F1.2',          3, 15, $umum, 'Sampul ada coretan bunga.',                false, 5],
            ['Topi',              'Pakaian',        'Hitam',       'Parkiran FILKOM',           3, 5,  $mhs,  'Ada bordir kecil di bagian belakang.',     false, 7],
            ['Mouse nirkabel',    'Elektronik',     'Putih',       'Lab Komputer F4.1',         4, 22, $ob,   'Penerima USB masih terpasang.',            true,  2],
            ['Sweater',           'Pakaian',        'Merah marun', 'Koridor Lantai 3 Gedung F', 4, 8,  $mhs,  'Ada noda kecil di lengan kanan.',          false, 3],
            ['KTM',               'Dokumen',        'Biru',        'Kantin FILKOM',             5, 18, $mhs,  'Foto pemilik berkacamata.',                false, 1],
            ['Tempat makan',      'Barang Pribadi', 'Hijau',       'Ruang Kelas F2.4',          5, 4,  $ob,   'Tutup ada stiker bintang.',                true,  2],
        ];

        foreach ($riwayat as [$name, $cat, $color, $place, $bulanLalu, $tanggal, $reporter, $special, $dariOb, $hari]) {
            $foundAt = now()->startOfMonth()
                ->subMonthsNoOverflow($bulanLalu)
                ->addDays($tanggal - 1)
                ->setTime(9 + ($tanggal % 7), 20);

            $this->buat(
                $security, $obUser, $cats[$cat], $name, $color, $place,
                $foundAt, $lobby, $reporter, $special, $dariOb,
                $hari === null ? null : $foundAt->copy()->addDays($hari)->setTime(14, 10)
            );
        }

        // Satu laporan OB yang masih baru, untuk menguji notifikasi dan "Jadikan Data Barang"
        ObReport::create([
            'user_id'     => $obUser->id,
            'item_name'   => 'Payung',
            'category_id' => $cats['Barang Pribadi']->id,
            'color'       => 'Hitam',
            'description' => 'Payung hitam ditemukan di dekat jendela koridor. Belum diperiksa Security.',
            'location'    => 'Koridor Lantai 3 Gedung F',
            'found_at'    => now()->subHour(),
            'status'      => 'baru',
            'is_read'     => false,
        ]);
    }

    private function buat(
        User $security, User $obUser, Category $cat, string $name, string $color, string $place,
        Carbon $foundAt, StorageLocation $storage, Reporter $reporter, string $special,
        bool $dariOb, ?Carbon $diambilPada
    ): void {
        $this->no++;

        // Barang dari OB selalu punya laporan asal
        $laporan = null;
        if ($dariOb) {
            $laporan = new ObReport([
                'user_id'     => $obUser->id,
                'item_name'   => $name,
                'category_id' => $cat->id,
                'color'       => $color,
                'description' => $name . ' ditemukan di ' . $place . '.',
                'location'    => $place,
                'found_at'    => $foundAt,
                'status'      => 'dicatat',
                'is_read'     => true,
            ]);
            $laporan->created_at = $foundAt->copy()->addMinutes(10);
            $laporan->updated_at = $foundAt->copy()->addHours(1);
            $laporan->save();
        }

        $item = Item::create([
            'name'                => $name,
            'category_id'         => $cat->id,
            'color'               => $color,
            'description'         => $name . ' ditemukan di ' . $place . '.',
            'special_features'    => $special,
            'found_location'      => $place,
            'found_at'            => $foundAt,
            'storage_location_id' => $storage->id,
            'reporter_id'         => $reporter->id,
            'ob_report_id'        => $laporan?->id,
            'status'              => $diambilPada ? 'sudah_diambil' : 'belum_diambil',
            'created_by'          => $security->id,
        ]);

        if ($diambilPada) {
            Pickup::create([
                'item_id'        => $item->id,
                'taker_name'     => self::PENGAMBIL[$this->no % count(self::PENGAMBIL)],
                'taker_identity' => '0812000' . str_pad($this->no, 5, '0', STR_PAD_LEFT),
                'notes'          => 'Data contoh.',
                'verified_by'    => $security->id,
                'picked_at'      => $diambilPada,
            ]);
        }
    }
}