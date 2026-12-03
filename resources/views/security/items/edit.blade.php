@extends('layouts.panel')
@section('title', 'Ubah Data Barang')
@section('heading', 'Ubah Data Barang')
@section('subheading', $item->code . ' · ' . $item->name)

@section('content')
<form method="POST" action="{{ route('security.items.update', $item) }}" enctype="multipart/form-data">
    @csrf
    @method('PUT')
    @include('security.items._form')

    <div class="form-actions">
        <button class="btn btn-orange">Simpan Perubahan</button>
        <a href="{{ route('security.items.index') }}" class="btn btn-outline">Batal</a>
    </div>
</form>
@endsection