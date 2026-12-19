@extends('layouts.app')
@section('title', 'Tambah Ekspedisi')
@section('content')
<div class='topbar'>
    <div><h1>Tambah Ekspedisi</h1></div>
    <a class='btn' href='{{ route('admin.ekspedisi.index') }}'>Kembali</a>
</div>
<div class='card'>
    <form action='{{ route('admin.ekspedisi.store') }}' method='POST'>
        @csrf
        @include('admin.ekspedisi._form')
        <div class='actions' style='margin-top: 18px;'>
            <button class='btn btn-primary' type='submit'>Simpan</button>
            <a class='btn' href='{{ route('admin.ekspedisi.index') }}'>Batal</a>
        </div>
    </form>
</div>
@endsection