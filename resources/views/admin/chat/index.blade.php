@extends('layouts.admin')
@section('judul', 'Chat Pelanggan')
@section('isi')
<div class="hd"><div><h1 class="t">Chat Pelanggan</h1><p>Balas pertanyaan pelanggan langsung di sini.</p></div></div>

<div class="obrolan">
    {{-- Kiri: daftar percakapan, yang terbaru di atas --}}
    <aside class="card">
        @forelse ($daftar as $c)
            @php($akhir = $terakhir->get($c->id_percakapan))
            @php($jumlahBaru = (int) $belumDibaca->get($c->id_percakapan, 0))
            <a class="orang {{ $aktif && $aktif->id_percakapan === $c->id_percakapan ? 'on' : '' }}" href="{{ route('admin.chat.show', $c) }}">
                <span><b>{{ $c->pengguna->nama_lengkap ?? 'Pelanggan' }}</b>@if ($jumlahBaru > 0) <span class="pill wait">{{ $jumlahBaru }} baru</span>@endif</span>
                <small>{{ $c->terakhir_diperbarui ? \Illuminate\Support\Carbon::parse($c->terakhir_diperbarui)->format('d M H.i') : '' }}@if ($akhir) · {{ \Illuminate\Support\Str::limit($akhir->isi, 40) }} @endif</small>
            </a>
        @empty
            <p>Belum ada percakapan.</p>
        @endforelse
    </aside>

    {{-- Kanan: percakapan yang dibuka --}}
    <section class="card">
        @if ($aktif)
            <div class="ch">
                <div><h2>{{ $aktif->pengguna->nama_lengkap ?? 'Pelanggan' }}</h2><small>{{ $aktif->pengguna->no_hp ?? '' }}</small></div>
                <a class="b b-o b-s" href="{{ route('admin.pelanggan.show', $aktif->id_pengguna) }}">Lihat pelanggan</a>
            </div>
            @if ($pesananTerkait)
                <div class="note">
                    Pesanan {{ $pesananTerkait->no_pesanan }} · Total Rp {{ number_format((float) $pesananTerkait->total, 0, ',', '.') }} · Status {{ $pesananTerkait->status }}
                    <a href="{{ route('admin.pesanan.show', $pesananTerkait->id_pesanan) }}">Buka pesanan</a>
                </div>
            @endif
            <div class="gelembung" id="daftar-pesan">
                @forelse ($pesan as $p)
                    @php($dariPelanggan = (int) $p->id_pengirim === (int) $aktif->id_pengguna)
                    <div class="pesan {{ $dariPelanggan ? 'masuk' : 'keluar' }}">{{ $p->isi }}<small>{{ $dariPelanggan ? ($aktif->pengguna->nama_lengkap ?? 'Pelanggan') : 'Petugas' }} · {{ \Illuminate\Support\Carbon::parse($p->waktu)->format('d M Y H.i') }}</small></div>
                @empty
                    <p>Belum ada pesan.</p>
                @endforelse
            </div>
            <form method="POST" action="{{ route('admin.chat.store', $aktif) }}">
                @csrf
                <div class="chips" style="margin-bottom:10px">
                    <button type="button" class="chip cepat" data-isi="Pesanan Anda sudah divalidasi.">Pesanan sudah divalidasi</button>
                    <button type="button" class="chip cepat" data-isi="Stok tersedia.">Stok tersedia</button>
                    <button type="button" class="chip cepat" data-isi="Mohon tunggu, kami cek dulu.">Mohon tunggu, kami cek dulu</button>
                </div>
                <div class="fld">
                    <label for="isi">Balasan</label>
                    <textarea class="inp" id="isi" name="isi" rows="2" maxlength="2000" required>{{ old('isi') }}</textarea>
                    @error('isi') <small>{{ $message }}</small> @enderror
                </div>
                <button class="b b-p" type="submit">Kirim</button>
            </form>
        @else
            <p>Belum ada percakapan. Percakapan muncul setelah pelanggan mengirim pesan pertama.</p>
        @endif
    </section>
</div>

<script>
    document.querySelectorAll('.cepat').forEach(function (tombol) {
        tombol.addEventListener('click', function () {
            var kotak = document.getElementById('isi');
            kotak.value = tombol.dataset.isi;
            kotak.focus();
        });
    });
    var daftarPesan = document.getElementById('daftar-pesan');
    if (daftarPesan) { daftarPesan.scrollTop = daftarPesan.scrollHeight; }
</script>
@endsection
