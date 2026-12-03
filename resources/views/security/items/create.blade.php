@extends('layouts.panel')
@section('title', 'Catat Barang Temuan')
@section('heading', 'Catat Barang Temuan')
@section('subheading', 'Isi data barang dan pelapor. Informasi umum barang akan tampil di katalog publik.')

@section('content')
<form method="POST" action="{{ route('security.items.store') }}" enctype="multipart/form-data">
    @csrf
    @include('security.items._form')

    <div class="form-actions">
        <button class="btn btn-orange">Simpan</button>
        <a href="{{ route('security.items.index') }}" class="btn btn-outline">Batal</a>
    </div>
</form>
@endsection