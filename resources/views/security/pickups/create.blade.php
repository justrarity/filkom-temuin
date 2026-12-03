@extends('layouts.panel')
@section('title', 'Catat Pengambilan')
@section('heading', 'Catat Pengambilan Barang')
@section('subheading', $item->code . ' · ' . $item->name)

@section('content')
@if($errors->any())
    <div class="alert alert-error">Ada isian yang belum sesuai. Periksa pesan di bawah kolom yang bermasalah.</div>
@endif

<form method="POST" action="{{ route('security.pickups.store', $item) }}" enctype="multipart/form-data">
    @csrf

    <div class="form-grid">
        {{-- ===== Ringkasan barang ===== --}}
        <section class="panel-card">
            <h2>Barang yang Diambil</h2>
            <table class="detail-table">
                <tr><td>ID barang</td><td>{{ $item->code }}</td></tr>
                <tr><td>Nama barang</td><td><b>{{ $item->name }}</b></td></tr>
                <tr><td>Kategori</td><td>{{ $item->category->name }}</td></tr>
                <tr><td>Warna</td><td>{{ $item->color }}</td></tr>
                <tr><td>Ditemukan di</td><td>{{ $item->found_location }}</td></tr>
                <tr><td>Tanggal ditemukan</td><td>{{ $item->found_at->format('d M Y, H:i') }} WIB</td></tr>
                <tr><td>Lokasi penyimpanan</td><td>{{ $item->storageLocation->name }}</td></tr>
            </table>
            <p class="hint" style="margin-top:14px">
                Pastikan pemilik sudah memeriksa barangnya langsung. Waktu pengambilan dan nama petugas
                ({{ auth()->user()->name }}) dicatat otomatis.
            </p>
        </section>

        {{-- ===== Form pengambil ===== --}}
        <section class="panel-card">
            <h2>Data Pengambil</h2>

            <div class="form-group">
                <label for="taker_name">Nama pengambil</label>
                <input type="text" id="taker_name" name="taker_name" value="{{ old('taker_name') }}"
                       class="@error('taker_name') is-invalid @enderror" autofocus>
                @error('taker_name')<span class="field-error">{{ $message }}</span>@enderror
            </div>

            <div class="form-group">
                <label for="taker_identity">NIM atau nomor HP</label>
                <input type="text" id="taker_identity" name="taker_identity" value="{{ old('taker_identity') }}"
                       class="@error('taker_identity') is-invalid @enderror" placeholder="Contoh: 255150701111037">
                <span class="hint">Digunakan untuk menghubungi kembali jika terjadi kesalahan pengambilan.</span>
                @error('taker_identity')<span class="field-error">{{ $message }}</span>@enderror
            </div>

            <div class="form-group">
                <label for="notes">Catatan <small>(opsional)</small></label>
                <textarea id="notes" name="notes" class="@error('notes') is-invalid @enderror"
                          placeholder="Contoh: pemilik menyebutkan stiker di bagian bawah">{{ old('notes') }}</textarea>
                @error('notes')<span class="field-error">{{ $message }}</span>@enderror
            </div>

            <div class="form-group">
                <label for="photo">Foto serah terima</label>
                <input type="file" id="photo" name="photo" accept="image/png,image/jpeg,image/webp"
                       class="@error('photo') is-invalid @enderror">
                <span class="hint">Foto saat barang diserahkan. Maksimal 2 MB (JPG, PNG, atau WEBP). Hanya untuk dokumentasi internal.</span>
                @error('photo')<span class="field-error">{{ $message }}</span>@enderror
                <span class="field-error" id="photo-error" style="display:none"></span>
                <div class="photo-preview" id="photo-preview"></div>
            </div>
        </section>
    </div>

    <div class="form-actions">
        <button class="btn btn-orange" onclick="return confirm('Simpan pengambilan? Status barang akan berubah menjadi Sudah Diambil.')">Simpan Pengambilan</button>
        <a href="{{ route('security.items.index') }}" class="btn btn-outline">Batal</a>
    </div>
</form>

<script>
    // Pratinjau foto dan cek ukuran maksimal 2 MB
    document.getElementById('photo').addEventListener('change', function () {
        var box = document.getElementById('photo-preview');
        var err = document.getElementById('photo-error');
        var file = this.files[0];
        err.style.display = 'none';
        box.innerHTML = '';

        if (!file) { return; }

        if (file.size > 2 * 1024 * 1024) {
            err.textContent = 'Ukuran foto melebihi 2 MB. Pilih foto yang lebih kecil.';
            err.style.display = 'block';
            this.value = '';
            return;
        }

        var reader = new FileReader();
        reader.onload = function (e) {
            box.innerHTML = '<img src="' + e.target.result + '" alt="Pratinjau foto"><span>Pratinjau foto serah terima</span>';
        };
        reader.readAsDataURL(file);
    });
</script>
@endsection