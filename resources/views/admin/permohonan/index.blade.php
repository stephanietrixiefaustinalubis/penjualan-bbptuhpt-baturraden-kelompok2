@extends('layouts.admin')

@section('judul', 'Permohonan Bibit & Hijauan')

@section('isi')
@php
    $tgl = fn ($d, $f = 'D, j M') => $d ? $d->locale('id')->translatedFormat($f) : '-';
@endphp
<div class="hd"><div><h1 class="t">Permohonan Bibit &amp; Hijauan</h1><p>Permohonan sapi, kambing, dan hijauan pakan dari pelanggan, diproses sesuai SOP.</p></div></div>

<div class="chips">
    <a class="chip" href="{{ route('admin.pesanan.index') }}">Pesanan Produk Olahan</a>
    <a class="chip on" href="{{ route('admin.permohonan.index') }}">Permohonan Bibit &amp; Hijauan</a>
</div>
<div class="chips">
    @foreach ($jumlah as $f => [$label, $n])
        <a class="chip {{ $filter === $f ? 'on' : '' }}" href="{{ route('admin.permohonan.index', array_filter(['filter' => $f, 'cari' => $cari])) }}">{{ $label }} <small>({{ $n }})</small></a>
    @endforeach
</div>
<div class="note g" style="margin-bottom:14px"><span>Alur sesuai SOP: <b>surat balasan</b> (maks. 5 hari kerja) → <b>koordinasi petugas</b> → <b>kontrak</b> → <b>pembayaran</b> → <b>serah terima</b>.</span></div>

<div class="card">
    <form method="GET" class="bar">
        @if ($filter)<input type="hidden" name="filter" value="{{ $filter }}">@endif
        <input class="inp" name="cari" value="{{ $cari }}" placeholder="Cari kode, pemohon, atau bibit" style="max-width:320px">
        <select class="inp" name="jenis" aria-label="Jenis" style="max-width:190px">
            <option value="">Semua jenis</option>
            <option value="bibit" @selected($jenis === 'bibit')>Bibit</option>
            <option value="hijauan" @selected($jenis === 'hijauan')>Hijauan</option>
        </select>
        <select class="inp" name="tahap" aria-label="Tahap" style="max-width:220px">
            <option value="">Semua tahap</option>
            @foreach (\App\Enums\TahapPermohonan::cases() as $t)
                <option value="{{ $t->value }}" @selected($tahap === $t->value)>{{ $t->label() }}</option>
            @endforeach
        </select>
        <button class="b b-p" type="submit">Cari</button>
        @if ($jenis || $tahap || $cari)<a class="b b-o" href="{{ route('admin.permohonan.index') }}">Reset</a>@endif
    </form>
    <div class="tblw"><table class="tbl">
        <thead><tr><th>Permohonan</th><th>Pemohon</th><th>Bibit / Hijauan</th><th>Tahap</th><th>Tenggat</th><th></th></tr></thead>
        <tbody>
        @forelse ($items as $p)
            @php
                $berakhir = $p->status->berakhir();
                [$pill, $warna, $tenggat] = match (true) {
                    $p->status->value === 'ditolak' => ['Ditolak', 'bad', $p->suratBalasanTerakhir?->alasan ?? '-'],
                    $p->status->value === 'dibatalkan' => ['Dibatalkan', 'mute', '-'],
                    $p->status->value === 'selesai' => ['Selesai', 'ok', 'Serah terima '.$tgl($p->serahTerimaTerakhir?->tanggal_selesai, 'j M')],
                    default => match ($p->tahap->value) {
                        'pengajuan' => ['Perlu surat balasan', 'wait', 'Batas '.$tgl($p->batas_surat_balasan)],
                        'surat_balasan' => ['Koordinasi petugas', 'wait', 'Hubungi pemohon'],
                        'koordinasi' => ['Perlu kontrak', 'info', 'Unggah kontrak'],
                        'kontrak' => ['Kontrak & pembayaran', 'info', 'Menunggu pemohon'],
                        'pembayaran' => ['Menunggu pembayaran', 'info', 'Pembayaran dibuka'],
                        default => ['Serah terima', 'info', $tgl($p->serahTerimaTerakhir?->jadwal)],
                    },
                };
            @endphp
            <tr>
                <td><b>{{ $p->no_permohonan }}</b><br><small>Dikirim {{ $tgl($p->tanggal_kirim) }}</small></td>
                <td>{{ $p->pengguna->nama_lengkap }}<br><small>{{ $p->pengguna->no_hp }}</small></td>
                <td>{{ $p->ringkasan }}</td>
                <td><span class="pill {{ $warna }}">{{ $pill }}</span></td>
                <td>{{ \Illuminate\Support\Str::limit($tenggat, 40) }}</td>
                <td class="r"><a class="b b-s {{ $berakhir ? 'b-o' : 'b-p' }}" href="{{ route('admin.permohonan.show', $p) }}">{{ $berakhir ? 'Detail' : 'Proses' }}</a></td>
            </tr>
        @empty
            <tr><td colspan="6">Belum ada permohonan.</td></tr>
        @endforelse
        </tbody>
    </table></div>
    {{ $items->links('partials.halaman') }}
</div>
@endsection