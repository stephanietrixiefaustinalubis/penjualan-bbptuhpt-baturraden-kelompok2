@extends('layouts.app')
@section('judul', 'Form Permohonan Hijauan Pakan')
@section('subjudul', 'Ajukan permohonan hijauan pakan dalam 4 langkah.')
@section('isi')
    @include('permohonan.partials.kelengkapan', ['jenis' => 'hijauan'])
@endsection