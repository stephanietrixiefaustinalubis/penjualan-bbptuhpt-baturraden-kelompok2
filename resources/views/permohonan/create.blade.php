@extends('layouts.app')
@section('judul', 'Tambah Permohonan')
@section('isi')
<h1>Tambah Permohonan</h1>
<form action="{{ route('permohonan.store') }}" method="POST">
    @csrf 
    @include('permohonan._form')
    <button type="submit">Simpan</button>
    <a href="{{ route('permohonan.index') }}">Batal</a>
</form>
@endsection
