@extends('layouts.app')
@section('judul', 'Ubah Permohonan')
@section('isi')
<h1>Ubah Permohonan</h1>
<form action="{{ route('permohonan.update', $item) }}" method="POST">
    @csrf @method('PUT')
    @include('permohonan._form')
    <button type="submit">Simpan</button>
    <a href="{{ route('permohonan.index') }}">Batal</a>
</form>
@endsection
