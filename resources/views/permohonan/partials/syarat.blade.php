@include('permohonan.partials.langkah', ['aktif' => 1])
<div class="kolom-form">
<form method="POST" action="{{ route("permohonan.$jenis.syarat.simpan") }}" class="card form" style="gap:18px">
    @csrf
    <h3>Syarat dan Ketentuan</h3>
    <p style="margin:0;font-size:15px;line-height:1.6;color:#423926">Dalam rangka peningkatan pelayanan BBPTUHPT Baturraden kepada para pengguna layanan, maka dalam form permohonan ini pengguna layanan/pemohon mengisi:</p>
    <ol class="syr">
        @foreach ([
            ['Surat Rekomendasi Dinas (tanda tangan mengetahui Dinas)', true, 'Kelengkapan data'],
            ['Surat Keterangan Mengetahui Perkumpulan / asosiasi peternak atau cluster yang ditandatangani', false, 'Kelengkapan data'],
            ['Foto Open Camera kandang dan pakan HPT', true, 'Kelengkapan data'],
            ['Foto KTP', true, 'Data diri'],
            ['Nomor HP yang bisa dihubungi', true, 'Data diri'],
            ['Alamat lengkap', true, 'Data diri'],
            ['Mencantumkan jenis dan jumlah '.$jenis.' yang diminta', true, 'Pengajuan'],
        ] as [$teks, $wajib, $di])
            <li><span class="no">{{ $loop->iteration }}</span><span>{{ $teks }}@if ($wajib)<span class="rq"> *</span>@endif</span><span class="to">{{ $di }}</span></li>
        @endforeach
    </ol>
    <label class="cb"><input type="checkbox" name="setuju" value="1" required><i>✓</i><span>Saya telah membaca dan menyetujui syarat dan ketentuan permohonan {{ $jenis === 'bibit' ? 'bibit' : 'hijauan pakan' }} BBPTUHPT Baturraden.</span></label>
    <div class="nav2"><a class="btn btn-o" href="{{ route('katalog') }}">Batal</a><button class="btn btn-p" type="submit">Lanjut: Data Diri</button></div>
</form>
</div>