@extends('layouts.panel')
@section('title', 'Catat Barang Temuan')
@section('heading', 'Catat Barang Temuan')
@section('subheading', 'Isi data barang dan pelapor. Informasi umum barang akan tampil di katalog publik.')

@section('content')
@php $laporanId = old('from_report', isset($report) ? $report->id : null); @endphp

@if(isset($report))
    <div class="info-note">
        Form ini terisi otomatis dari laporan <b>{{ $report->code }}</b> oleh {{ $report->user->name ?? 'OB' }}.
        Lengkapi <b>lokasi penyimpanan</b> dan <b>nomor HP pelapor</b>, lalu simpan.
        Foto dari laporan akan ikut disalin jika Anda tidak mengunggah foto baru.
    </div>
@endif

<form method="POST" action="{{ route('security.items.store') }}" enctype="multipart/form-data">
    @csrf
    @if($laporanId)
        <input type="hidden" name="from_report" value="{{ $laporanId }}">
    @endif

    @include('security.items._form')

    <div class="form-actions">
        <button class="btn btn-orange">Simpan</button>
        <a href="{{ route('security.items.index') }}" class="btn btn-outline">Batal</a>
    </div>
</form>
@endsection