@extends('layouts.app')
@section('judul', 'Form Permohonan Bibit')
@section('subjudul', 'Ajukan permohonan bibit sapi atau kambing perah dalam 4 langkah.')
@section('isi')
    @include('permohonan.partials.kelengkapan', ['jenis' => 'bibit'])
@endsection