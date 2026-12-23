@extends('layouts.admin')

@section('judul', 'Chat Pelanggan')

@section('isi')
<h1>Chat Pelanggan</h1>
<p class="sub">Balas pertanyaan pelanggan langsung di sini.</p>

<div style="display:flex; gap:16px; align-items:flex-start">

    {{-- Kiri: daftar percakapan, yang terbaru di atas --}}
    <aside style="flex:0 0 300px">
        @forelse ($daftar as $c)
            @php($akhir = $terakhir->get($c->id_percakapan))
            @php($jumlahBaru = (int) $belumDibaca->get($c->id_percakapan, 0))
            <p>
                <a href="{{ route('admin.chat.show', $c) }}">
                    <strong>{{ $c->pengguna->nama_lengkap ?? 'Pelanggan' }}</strong>
                    @if ($aktif && $aktif->id_percakapan === $c->id_percakapan) (dibuka) @endif
                </a>
                @if ($jumlahBaru > 0) <span>[{{ $jumlahBaru }} baru]</span> @endif
                <br>
                <small>
                    {{ $c->terakhir_diperbarui ? \Illuminate\Support\Carbon::parse($c->terakhir_diperbarui)->format('d M H.i') : '' }}
                    @if ($akhir) &middot; {{ \Illuminate\Support\Str::limit($akhir->isi, 50) }} @endif
                </small>
            </p>
        @empty
            <p class="sub">Belum ada percakapan.</p>
        @endforelse
    </aside>

    {{-- Kanan: percakapan yang dibuka --}}
    <section style="flex:1">
        @if ($aktif)
            <div class="kartu">
                <strong>{{ $aktif->pengguna->nama_lengkap ?? 'Pelanggan' }}</strong>
                <p class="sub">{{ $aktif->pengguna->no_hp ?? '' }}</p>
                <a href="{{ route('admin.pelanggan.show', $aktif->id_pengguna) }}">Lihat pelanggan</a>
            </div>

            @if ($pesananTerkait)
                <div class="kartu">
                    <strong>Konteks</strong>
                    <p>
                        Pesanan {{ $pesananTerkait->no_pesanan }} &middot;
                        Total Rp {{ number_format((float) $pesananTerkait->total, 0, ',', '.') }} &middot;
                        Status {{ $pesananTerkait->status }}
                        <a href="{{ route('admin.pesanan.show', $pesananTerkait->id_pesanan) }}">Buka pesanan</a>
                    </p>
                </div>
            @endif

            <div class="kartu" id="daftar-pesan" style="max-height:420px; overflow:auto">
                @forelse ($pesan as $p)
                    @php($dariPelanggan = (int) $p->id_pengirim === (int) $aktif->id_pengguna)
                    <div class="pesan {{ $dariPelanggan ? 'pesan-pelanggan' : 'pesan-admin' }}">
                        <div>{{ $p->isi }}</div>
                        <small>
                            {{ $dariPelanggan ? ($aktif->pengguna->nama_lengkap ?? 'Pelanggan') : 'Petugas' }} &middot;
                            {{ \Illuminate\Support\Carbon::parse($p->waktu)->format('d M Y H.i') }}
                        </small>
                    </div>
                @empty
                    <p class="sub">Belum ada pesan.</p>
                @endforelse
            </div>

            <form method="POST" action="{{ route('admin.chat.store', $aktif) }}">
                @csrf
                <p class="sub">Balasan cepat:</p>
                <div>
                    <button type="button" class="cepat" data-isi="Pesanan Anda sudah divalidasi.">Pesanan sudah divalidasi</button>
                    <button type="button" class="cepat" data-isi="Stok tersedia.">Stok tersedia</button>
                    <button type="button" class="cepat" data-isi="Mohon tunggu, kami cek dulu.">Mohon tunggu, kami cek dulu</button>
                </div>
                <div class="kolom">
                    <label for="isi">Balasan</label>
                    <textarea id="isi" name="isi" rows="3" maxlength="2000" required>{{ old('isi') }}</textarea>
                    @error('isi') <small>{{ $message }}</small> @enderror
                </div>
                <button class="tombol" type="submit">Kirim</button>
            </form>
        @else
            <p class="sub">Belum ada percakapan. Percakapan muncul setelah pelanggan mengirim pesan pertama.</p>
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