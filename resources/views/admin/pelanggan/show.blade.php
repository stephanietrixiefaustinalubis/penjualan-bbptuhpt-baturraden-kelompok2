@extends('layouts.admin')
@section('judul', 'Detail Pelanggan')

@section('isi')
<div class="hd">
    <div>
        <h1 class="t">{{ $item->nama_lengkap }}</h1>
    </div>
    <div>
        <a class="b b-o" href="{{ route('admin.pelanggan.index') }}">&larr; Daftar</a>
    </div>
</div>

<div class="grid g32">
    {{-- Kolom kiri: ringkasan dan riwayat --}}
    <div>
        <div class="grid g3" style="margin-bottom:16px">
            <div class="stat"><b>{{ $jumlah['pesanan'] }}</b><span>Pesanan</span></div>
            <div class="stat"><b>{{ $jumlah['permohonan'] }}</b><span>Permohonan bibit</span></div>
            <div class="stat"><b>Rp {{ number_format($totalLunas, 0, ',', '.') }}</b><span>Total lunas</span></div>
        </div>

        <div class="chips" style="margin-bottom:14px">
            @php($tampil = request('tampil'))
            <a class="chip {{ $tampil ? '' : 'on' }}" href="{{ route('admin.pelanggan.show', $item) }}">
                Semua ({{ $jumlah['semua'] }})
            </a>
            <a class="chip {{ $tampil === 'pesanan' ? 'on' : '' }}" href="{{ route('admin.pelanggan.show', [$item, 'tampil' => 'pesanan']) }}">
                Pesanan ({{ $jumlah['pesanan'] }})
            </a>
            <a class="chip {{ $tampil === 'permohonan' ? 'on' : '' }}" href="{{ route('admin.pelanggan.show', [$item, 'tampil' => 'permohonan']) }}">
                Permohonan ({{ $jumlah['permohonan'] }})
            </a>
        </div>

        <div class="card">
            <div class="ch"><h2>Riwayat pesanan &amp; permohonan</h2></div>
            <div class="tblw">
                <table class="tbl">
                    <thead>
                        <tr>
                            <th>Kode</th>
                            <th>Isi</th>
                            <th>Tanggal</th>
                            <th>Nilai</th>
                            <th>Status</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($riwayat as $baris)
                            <tr>
                                <td>{{ $baris['kode'] }} <small>{{ $baris['jenis'] }}</small></td>
                                <td>{{ $baris['isi'] }}</td>
                                <td>{{ $baris['tanggal'] }}</td>
                                <td>{{ $baris['nilai'] !== null ? 'Rp '.number_format((float) $baris['nilai'], 0, ',', '.') : '-' }}</td>
                                <td>{{ $baris['status'] }}</td>
                                <td class="r"><a class="b b-o b-s" href="{{ $baris['url'] }}">Buka</a></td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6">Belum ada pesanan atau permohonan.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- Kolom kanan: data pelanggan dan tombol aksi --}}
    <div>
        <div class="card">
            <div class="ch">
                <h2>{{ $item->nama_lengkap }}</h2>
                <span class="pill {{ $item->status_akun === 'aktif' ? 'ok' : 'mute' }}">{{ ucfirst($item->status_akun) }}</span>
            </div>

            <div class="kv">
                <span>Status akun</span><b>{{ ucfirst($item->status_akun) }}</b>
                <span>Pelanggan sejak</span><b>{{ $terdaftar }}</b>
                <span>No. HP / WA</span><b>{{ $item->no_hp }}</b>
                <span>Email</span><b>{{ $item->email ?? '-' }}</b>
                <span>Kota / kabupaten</span><b>{{ $item->kota_kabupaten ?? '-' }}</b>
                <span>Alamat</span><b>{{ $item->alamat ?? '-' }}</b>
            </div>

            <div class="aksi">
                <a class="b b-o b-s" href="{{ route('admin.pelanggan.edit', $item) }}">Ubah data</a>

                @if ($idPercakapan)
                    <a class="b b-p b-s" href="{{ route('admin.chat.show', $idPercakapan) }}">Chat pelanggan</a>
                @endif

                <form method="POST" action="{{ route('admin.pelanggan.update', $item) }}">
                    @csrf
                    @method('PATCH')
                    <input type="hidden" name="status_akun" value="{{ $item->status_akun === 'aktif' ? 'nonaktif' : 'aktif' }}">
                    <button class="b b-o b-s" type="submit">{{ $item->status_akun === 'aktif' ? 'Nonaktifkan akun' : 'Aktifkan akun' }}</button>
                </form>

                <form method="POST" action="{{ route('admin.pelanggan.destroy', $item) }}"
                      onsubmit="return confirm('Hapus pelanggan ini? Kalau sudah punya riwayat, akunnya hanya dinonaktifkan.')">
                    @csrf
                    @method('DELETE')
                    <button class="b b-d b-s" type="submit">Hapus pelanggan</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection