@extends('layouts.panel')
@section('title', 'Buat Laporan')
@section('heading', 'Halo, ' . auth()->user()->name)
@section('subheading', 'Laporkan barang temuan agar Security dapat mencatat dan menyimpannya.')

@section('actions')
    <a href="{{ route('ob.reports.index') }}" class="btn btn-outline">Lihat Laporan Saya</a>
@endsection

@section('content')
<div class="stat-cards">
    <div class="stat-card"><b>{{ $total }}</b><span>Laporan terkirim</span></div>
    <div class="stat-card"><b>{{ $menunggu }}</b><span>Menunggu Security</span></div>
    <div class="stat-card"><b>{{ $dicatat }}</b><span>Sudah dicatat</span></div>
</div>

@if($errors->any())
    <div class="alert alert-error">Ada isian yang belum sesuai. Periksa pesan di bawah kolom yang bermasalah.</div>
@endif

<form method="POST" action="{{ route('ob.reports.store') }}" enctype="multipart/form-data">
    @csrf

    <div class="form-grid">
        <section class="panel-card">
            <h2>Data Barang</h2>

            <div class="form-group">
                <label for="item_name">Nama / jenis barang</label>
                <input type="text" id="item_name" name="item_name" value="{{ old('item_name') }}"
                       class="@error('item_name') is-invalid @enderror" placeholder="Contoh: Charger laptop">
                @error('item_name')<span class="field-error">{{ $message }}</span>@enderror
            </div>

            <div class="form-group">
                <label for="category_id">Kategori</label>
                <select id="category_id" name="category_id" class="@error('category_id') is-invalid @enderror">
                    <option value="">Pilih kategori</option>
                    @foreach($categories as $c)
                        <option value="{{ $c->id }}" @selected(old('category_id') == $c->id)>{{ $c->name }}</option>
                    @endforeach
                </select>
                @error('category_id')<span class="field-error">{{ $message }}</span>@enderror
            </div>

            <div class="form-group">
                <label for="color">Warna</label>
                <input type="text" id="color" name="color" value="{{ old('color') }}"
                       class="@error('color') is-invalid @enderror" placeholder="Contoh: Hitam">
                @error('color')<span class="field-error">{{ $message }}</span>@enderror
            </div>

            <div class="form-group">
                <label for="location">Lokasi ditemukan</label>
                <input type="text" id="location" name="location" value="{{ old('location') }}"
                       class="@error('location') is-invalid @enderror" placeholder="Contoh: Ruang Kelas F2.3">
                @error('location')<span class="field-error">{{ $message }}</span>@enderror
            </div>

            <div class="form-group">
                <label for="found_at">Waktu ditemukan</label>
                <input type="datetime-local" id="found_at" name="found_at"
                       value="{{ old('found_at', now()->format('Y-m-d\TH:i')) }}"
                       class="@error('found_at') is-invalid @enderror">
                @error('found_at')<span class="field-error">{{ $message }}</span>@enderror
            </div>
        </section>

        <section class="panel-card">
            <h2>Keterangan dan Foto</h2>

            <div class="form-group">
                <label for="description">Deskripsi dan informasi tambahan</label>
                <textarea id="description" name="description" style="min-height:130px"
                          class="@error('description') is-invalid @enderror"
                          placeholder="Contoh: ditemukan di bawah meja dekat jendela, ada selotip di kabel">{{ old('description') }}</textarea>
                @error('description')<span class="field-error">{{ $message }}</span>@enderror
            </div>

            <div class="form-group">
                <label for="photo">Foto barang <small>(opsional)</small></label>
                <input type="file" id="photo" name="photo" accept="image/png,image/jpeg,image/webp"
                       class="@error('photo') is-invalid @enderror">
                <span class="hint">Maksimal 2 MB. Foto hanya terlihat oleh Security dan tidak tampil di katalog.</span>
                @error('photo')<span class="field-error">{{ $message }}</span>@enderror
                <span class="field-error" id="photo-error" style="display:none"></span>
                <div class="photo-preview" id="photo-preview"></div>
            </div>
        </section>
    </div>

    <div class="form-actions">
        <button class="btn btn-orange" onclick="return confirm('Kirim laporan ini ke Security?')">Kirim Laporan</button>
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
            box.innerHTML = '<img src="' + e.target.result + '" alt="Pratinjau foto"><span>Pratinjau foto</span>';
        };
        reader.readAsDataURL(file);
    });
</script>
@endsection