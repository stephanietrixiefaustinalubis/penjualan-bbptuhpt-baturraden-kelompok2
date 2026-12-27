@include('permohonan.partials.langkah', ['aktif' => 4])
@php
    $terpilih = $produk->firstWhere('id_produk', (int) old('id_produk', $isian['id_produk'] ?? 0)) ?? $produk->first();
@endphp
<div class="kolom-form">
<form method="POST" action="{{ route("permohonan.$jenis.store") }}" class="card form" style="gap:18px">
    @csrf
    <h3>Pengajuan Permohonan</h3>
    @if (! $terpilih)
        <div class="note">Belum ada produk {{ $jenis }} yang bisa diajukan.</div>
    @elseif ($jenis === 'bibit')
        <p class="mini2">Cantumkan jenis dan jumlah bibit yang diminta <span class="rq">*</span></p>
        <div class="f2">
            <div class="fld"><label for="id_produk">Jenis bibit</label>
                <select class="input" id="id_produk" name="id_produk">
                    @foreach ($produk as $p)
                        <option value="{{ $p->id_produk }}" data-umur='@json($p->varianHarga->pluck('rentang_umur')->filter()->unique()->values())' @selected($p->id_produk === $terpilih->id_produk)>{{ $p->nama_produk }}</option>
                    @endforeach
                </select></div>
            <div class="fld"><label for="jumlah">Jumlah bibit</label><input class="input" id="jumlah" type="number" name="jumlah" min="1" value="{{ old('jumlah', $isian['jumlah'] ?? 1) }}" required></div>
        </div>
        <div class="f2">
            <div class="fld"><label for="jenis_kelamin">Jenis kelamin</label>
                <select class="input" id="jenis_kelamin" name="jenis_kelamin">
                    @foreach (['betina' => 'Betina', 'jantan' => 'Jantan'] as $nilai => $label)
                        <option value="{{ $nilai }}" @selected(old('jenis_kelamin', $isian['jenis_kelamin'] ?? '') === $nilai)>{{ $label }}</option>
                    @endforeach
                </select></div>
            <div class="fld"><label for="umur">Umur</label><select class="input" id="umur" name="umur" data-lama="{{ old('umur', $isian['umur'] ?? '') }}"></select></div>
        </div>
        <script>
        (function () {
            var p = document.getElementById('id_produk'), u = document.getElementById('umur');
            function isi() {
                var daftar = JSON.parse(p.options[p.selectedIndex].dataset.umur);
                u.innerHTML = '';
                (daftar.length ? daftar : ['']).forEach(function (x) {
                    var o = new Option(x || 'Belum ditentukan', x);
                    if (x === u.dataset.lama) o.selected = true;
                    u.add(o);
                });
            }
            p.addEventListener('change', isi); isi();
        })();
        </script>
    @else
        @php($foto = $terpilih->fotoProduk->sortBy('urutan')->first())
        <input type="hidden" name="id_produk" value="{{ $terpilih->id_produk }}">
        <div class="pcx">
            <span class="im" @if ($foto) style="background-image:url('{{ asset('storage/'.$foto->nama_file) }}')" @endif></span>
            <div><b>{{ $terpilih->nama_produk }}</b><span class="bd">{{ $terpilih->kategori->nama_kategori }}</span></div>
            <a class="gt" href="{{ route('katalog', ['kategori' => $terpilih->id_kategori]) }}">Ganti produk</a>
        </div>
        <div class="fld"><label for="jumlah">Jumlah <span class="rq">*</span></label>
            <div class="qty">
                <input class="input" id="jumlah" type="number" name="jumlah" min="1" value="{{ old('jumlah', $isian['jumlah'] ?? 1) }}" required>
                {{-- Satuan mengikuti produk yang dipilih. --}}
                <div class="seg" style="width:200px">
                    @foreach (['kg', 'polibag'] as $s)<button type="button" class="{{ $terpilih->satuan === $s ? 'on' : '' }}" @disabled($terpilih->satuan !== $s)>{{ $s }}</button>@endforeach
                </div>
            </div>
            <span class="hlp">Mis. 50 {{ $terpilih->satuan }} {{ \Illuminate\Support\Str::lower($terpilih->nama_produk) }}</span>
        </div>
    @endif
    <div class="fld"><label for="catatan">Catatan untuk admin (opsional)</label><input class="input" id="catatan" type="text" name="catatan" value="{{ old('catatan', $isian['catatan'] ?? '') }}" placeholder="Untuk kelompok ternak, kecamatan."></div>
    <div style="background:#F3F5E7;border-radius:14px;padding:16px 18px">
        <b style="color:#1F2D13">Ringkasan berkas</b>
        <ul class="syr" style="margin-top:10px">
            <li style="padding:10px 14px"><span class="no" style="background:#384929">✓</span><span>Data diri: {{ $pengguna->nama_lengkap }} · {{ $pengguna->no_hp }} · foto KTP</span></li>
            <li style="padding:10px 14px"><span class="no">✓</span><span>Dokumen: surat rekomendasi dinas, {{ isset($isian['berkas']['perkumpulan']) ? 'surat perkumpulan, ' : '' }}foto kandang dan pakan HPT</span></li>
        </ul>
    </div>
    <label class="cb"><input type="checkbox" name="benar" value="1" required><i>✓</i><span>Data dan dokumen di atas sudah benar.</span></label>
    <div class="nav2"><a class="btn btn-o" href="{{ route("permohonan.$jenis.kelengkapan") }}">Kembali</a><button class="btn btn-p" type="submit" @disabled(! $terpilih)>Kirim Permohonan</button></div>
</form>
</div>