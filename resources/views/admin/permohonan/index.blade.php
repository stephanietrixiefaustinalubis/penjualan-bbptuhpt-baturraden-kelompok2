@extends('layouts.admin')
@section('judul', 'Permohonan')
@section('isi')
    <div class="hd"><div><h1 class="t">Permohonan Bibit dan Hijauan</h1><p>Periksa berkas dan jalankan tahap permohonan.</p></div></div>
    <div class="card">

    <form method="GET" class="bar">
        <input class="inp" style="max-width:300px" name="cari" value="{{ $cari }}" placeholder="Nomor, pemohon, atau produk">
        <select class="inp" style="width:auto" name="jenis">
            <option value="">Semua jenis</option>
            @foreach (['bibit', 'hijauan'] as $j)
                <option value="{{ $j }}" @selected($jenis === $j)>{{ ucfirst($j) }}</option>
            @endforeach
        </select>
        <select class="inp" style="width:auto" name="tahap">
            <option value="">Semua tahap</option>
            @foreach (\App\Enums\TahapPermohonan::cases() as $t)
                <option value="{{ $t->value }}" @selected($tahap === $t->value)>{{ $t->label() }}</option>
            @endforeach
        </select>
        <button class="b b-p" type="submit">Saring</button>
    </form>

    <div class="tblw"><table class="tbl">
        <tr><th>Nomor</th><th>Pemohon</th><th>Permintaan</th><th>Tahap</th><th>Status</th><th>Aksi</th></tr>
        @forelse ($items as $p)
            <tr>
                <td>{{ $p->no_permohonan }}</td>
                <td>{{ $p->pengguna->nama_lengkap }}</td>
                <td>{{ $p->ringkasan }}</td>
                <td>{{ $p->tahap->label() }}</td>
                <td><span class="pill info">{{ $p->status->label() }}</span></td>
                <td class="r"><a class="b b-o b-s" href="{{ route('admin.permohonan.show', $p) }}">Detail</a></td>
            </tr>
        @empty
            <tr><td colspan="6">Belum ada permohonan.</td></tr>
        @endforelse
    </table></div>
    <p>
        @if ($items->previousPageUrl())<a href="{{ $items->previousPageUrl() }}">&laquo; Sebelumnya</a>@endif
        Halaman {{ $items->currentPage() }} dari {{ $items->lastPage() }}
        @if ($items->nextPageUrl())<a href="{{ $items->nextPageUrl() }}">Berikutnya &raquo;</a>@endif
    </p>
    </div>
@endsection