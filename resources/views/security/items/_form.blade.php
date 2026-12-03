@php
    $it  = $item ?? null;
    $rep = $it?->reporter;
@endphp

@if($errors->any())
    <div class="alert alert-error">Ada isian yang belum sesuai. Periksa pesan di bawah kolom yang bermasalah.</div>
@endif

<div class="form-grid">
    {{-- ===== Data barang ===== --}}
    <section class="panel-card">
        <h2>Data Barang</h2>

        <div class="form-group">
            <label for="name">Nama / jenis barang</label>
            <input type="text" id="name" name="name" value="{{ old('name', $it?->name) }}"
                   class="@error('name') is-invalid @enderror" placeholder="Contoh: Botol minum (tumbler)">
            @error('name')<span class="field-error">{{ $message }}</span>@enderror
        </div>

        <div class="form-group">
            <label for="category_id">Kategori</label>
            <select id="category_id" name="category_id" class="@error('category_id') is-invalid @enderror">
                <option value="">Pilih kategori</option>
                @foreach($categories as $c)
                    <option value="{{ $c->id }}" @selected(old('category_id', $it?->category_id) == $c->id)>{{ $c->name }}</option>
                @endforeach
            </select>
            @error('category_id')<span class="field-error">{{ $message }}</span>@enderror
        </div>

        <div class="form-group">
            <label for="color">Warna</label>
            <input type="text" id="color" name="color" value="{{ old('color', $it?->color) }}"
                   class="@error('color') is-invalid @enderror" placeholder="Contoh: Biru tua">
            @error('color')<span class="field-error">{{ $message }}</span>@enderror
        </div>

        <div class="form-group">
            <label for="found_location">Lokasi ditemukan</label>
            <input type="text" id="found_location" name="found_location" value="{{ old('found_location', $it?->found_location) }}"
                   class="@error('found_location') is-invalid @enderror" placeholder="Contoh: Ruang Kelas F2.3">
            @error('found_location')<span class="field-error">{{ $message }}</span>@enderror
        </div>

        <div class="form-group">
            <label for="found_at">Waktu ditemukan</label>
            <input type="datetime-local" id="found_at" name="found_at"
                   value="{{ old('found_at', ($it?->found_at ?? now())->format('Y-m-d\TH:i')) }}"
                   class="@error('found_at') is-invalid @enderror">
            @error('found_at')<span class="field-error">{{ $message }}</span>@enderror
        </div>

        <div class="form-group">
            <label for="storage_location_id">Lokasi penyimpanan</label>
            <select id="storage_location_id" name="storage_location_id" class="@error('storage_location_id') is-invalid @enderror">
                <option value="">Pilih lokasi penyimpanan</option>
                @foreach($locations as $l)
                    <option value="{{ $l->id }}" @selected(old('storage_location_id', $it?->storage_location_id) == $l->id)>{{ $l->name }}</option>
                @endforeach
            </select>
            <span class="hint">Pindahkan ke Lobby Gedung F jika barang dari ruang OB belum diambil saat petugas OB pulang.</span>
            @error('storage_location_id')<span class="field-error">{{ $message }}</span>@enderror
        </div>

        <div class="form-group">
            <label for="description">Deskripsi barang <small>(opsional)</small></label>
            <textarea id="description" name="description" class="@error('description') is-invalid @enderror">{{ old('description', $it?->description) }}</textarea>
            @error('description')<span class="field-error">{{ $message }}</span>@enderror
        </div>

        <div class="form-group">
            <label for="special_features">Ciri-ciri khusus <small>(opsional)</small></label>
            <textarea id="special_features" name="special_features" class="@error('special_features') is-invalid @enderror"
                      placeholder="Contoh: stiker kecil di bagian bawah, ada goresan di tutup">{{ old('special_features', $it?->special_features) }}</textarea>
            <span class="hint">Hanya terlihat oleh petugas. Tidak ditampilkan di katalog publik.</span>
            @error('special_features')<span class="field-error">{{ $message }}</span>@enderror
        </div>
    </section>

    {{-- ===== Foto dan pelapor ===== --}}
    <section class="panel-card">
        <h2>Foto Barang</h2>

        <div class="form-group">
            <input type="file" id="photo" name="photo" accept="image/png,image/jpeg,image/webp"
                   class="@error('photo') is-invalid @enderror">
            <span class="hint">Maksimal 2 MB (JPG, PNG, atau WEBP). Hanya untuk dokumentasi internal, tidak tampil di katalog.</span>
            @error('photo')<span class="field-error">{{ $message }}</span>@enderror
            <span class="field-error" id="photo-error" style="display:none"></span>

            <div class="photo-preview" id="photo-preview">
                @if($it?->photo)
                    <img src="{{ asset('storage/' . $it->photo) }}" alt="Foto barang saat ini">
                    <span>Foto saat ini. Pilih file baru untuk menggantinya.</span>
                @endif
            </div>
        </div>

        <h2 class="subhead">Data Pelapor</h2>

        <div class="form-group">
            <label for="reporter_name">Nama pelapor</label>
            <input type="text" id="reporter_name" name="reporter_name" value="{{ old('reporter_name', $rep?->name) }}"
                   class="@error('reporter_name') is-invalid @enderror">
            @error('reporter_name')<span class="field-error">{{ $message }}</span>@enderror
        </div>

        <div class="form-group">
            <label for="reporter_phone">Nomor HP</label>
            <input type="text" id="reporter_phone" name="reporter_phone" value="{{ old('reporter_phone', $rep?->phone) }}"
                   class="@error('reporter_phone') is-invalid @enderror" placeholder="Contoh: 081234567890">
            @error('reporter_phone')<span class="field-error">{{ $message }}</span>@enderror
        </div>

        <div class="form-group">
            <label for="reporter_type">Kategori pelapor</label>
            <select id="reporter_type" name="reporter_type" class="@error('reporter_type') is-invalid @enderror">
                <option value="">Pilih kategori pelapor</option>
                @foreach(['mahasiswa' => 'Mahasiswa', 'umum' => 'Umum', 'ob' => 'OB'] as $val => $label)
                    <option value="{{ $val }}" @selected(old('reporter_type', $rep?->type) == $val)>{{ $label }}</option>
                @endforeach
            </select>
            @error('reporter_type')<span class="field-error">{{ $message }}</span>@enderror
            <span class="hint">Data pelapor hanya terlihat oleh petugas.</span>
        </div>
    </section>
</div>

<script>
    // Pratinjau foto sebelum disimpan, dan cek ukuran maksimal 2 MB
    document.getElementById('photo').addEventListener('change', function () {
        var box = document.getElementById('photo-preview');
        var err = document.getElementById('photo-error');
        var file = this.files[0];
        err.style.display = 'none';

        if (!file) { return; }

        if (file.size > 2 * 1024 * 1024) {
            err.textContent = 'Ukuran foto melebihi 2 MB. Pilih foto yang lebih kecil.';
            err.style.display = 'block';
            this.value = '';
            return;
        }

        var reader = new FileReader();
        reader.onload = function (e) {
            box.innerHTML = '<img src="' + e.target.result + '" alt="Pratinjau foto"><span>Pratinjau foto baru</span>';
        };
        reader.readAsDataURL(file);
    });
</script>