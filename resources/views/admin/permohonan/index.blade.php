@extends('layouts.admin')
@section('judul', 'Permohonan')
@section('isi')
    @include('permohonan.partials.gaya')
    <h1>Permohonan Bibit dan Hijauan</h1>

    <form method="GET" class="pm-saring" style="margin:14px 0">
        <input name="cari" value="{{ $cari }}" placeholder="Nomor, pemohon, atau produk">
        <select name="jenis">
            <option value="">Semua jenis</option>
            @foreach (['bibit', 'hijauan'] as $j)
                <option value="{{ $j }}" @selected($jenis === $j)>{{ ucfirst($j) }}</option>
            @endforeach
        </select>
        <select name="tahap">
            <option value="">Semua tahap</option>
            @foreach (\App\Enums\TahapPermohonan::cases() as $t)
                <option value="{{ $t->value }}" @selected($tahap === $t->value)>{{ $t->label() }}</option>
            @endforeach
        </select>
        <button class="tombol" type="submit">Saring</button>
    </form>

    <table>
        <tr><th>Nomor</th><th>Pemohon</th><th>Permintaan</th><th>Tahap</th><th>Status</th><th>Aksi</th></tr>
        @forelse ($items as $p)
            <tr>
                <td>{{ $p->no_permohonan }}</td>
                <td>{{ $p->pengguna->nama_lengkap }}</td>
                <td>{{ $p->ringkasan }}</td>
                <td>{{ $p->tahap->label() }}</td>
                <td>{{ $p->status->label() }}</td>
                <td><a href="{{ route('admin.permohonan.show', $p) }}">Detail</a></td>
            </tr>
        @empty
            <tr><td colspan="6">Belum ada permohonan.</td></tr>
        @endforelse
    </table>
    <p>
        @if ($items->previousPageUrl())<a href="{{ $items->previousPageUrl() }}">&laquo; Sebelumnya</a>@endif
        Halaman {{ $items->currentPage() }} dari {{ $items->lastPage() }}
        @if ($items->nextPageUrl())<a href="{{ $items->nextPageUrl() }}">Berikutnya &raquo;</a>@endif
    </p>
@endsection