@extends('layouts.app')
@section('title', 'Edit Ekspedisi')
@section('content')
<div class='topbar'>
    <div><h1>Edit Ekspedisi</h1></div>
    <a class='btn' href='{{ route('admin.ekspedisi.index') }}'>Kembali</a>
</div>
<div class='card'>
    <form action='{{ route('admin.ekspedisi.update', $ekspedisi) }}' method='POST'>
        @csrf
        @method('PUT')
        @include('admin.ekspedisi._form')
        <div class='actions' style='margin-top: 18px;'>
            <button class='btn btn-primary' type='submit'>Simpan Perubahan</button>
            <a class='btn' href='{{ route('admin.ekspedisi.index') }}'>Batal</a>
        </div>
    </form>
</div>
@endsection