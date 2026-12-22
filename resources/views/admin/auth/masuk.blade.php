<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Masuk dan Daftar Admin · BBPTUHPT</title>
</head>
<body>
<header>
    <a href="{{ route('admin.masuk') }}">BBPTUHPT Ruang Pengelola</a>
</header>

<main>
    <h1>Ruang Pengelola BBPTUHPT</h1>
    <p>Masuk untuk mengelola pesanan, permohonan bibit, stok, harga, dan percakapan pelanggan.</p>

    @if (session('status'))
        <div role="status">{{ session('status') }}</div>
    @endif

    @php $tabDaftar = $errors->hasBag('daftar'); @endphp
    @php $e = $errors->getBag('daftar'); @endphp
    {{-- Penanda form: old('form') === 'ajukan' berarti isian lama berasal dari form Ajukan Akun. --}}
    @php $dariAjukan = old('form') === 'ajukan'; @endphp

    <div>
        <button type="button" data-tab="masuk">Masuk</button>
        <button type="button" data-tab="daftar">Daftar</button>
    </div>

    {{-- Form Masuk --}}
    <form id="form-masuk" method="POST" action="{{ route('admin.masuk.proses') }}" @if($tabDaftar) hidden @endif>
        @csrf
        <div>
            <label for="email">Email</label>
            <input type="text" id="email" name="email" value="{{ $dariAjukan ? '' : old('email') }}" autofocus>
            @error('email') <small>{{ $message }}</small> @enderror
        </div>
        <div>
            <label for="kata_sandi">Kata sandi</label>
            <input type="password" id="kata_sandi" name="kata_sandi">
            @error('kata_sandi') <small>{{ $message }}</small> @enderror
        </div>
        <label><input type="checkbox" name="remember" value="1"> Ingat saya di perangkat ini</label>
        <button type="submit">Masuk</button>
        <p>Belum punya akun petugas? <a href="#daftar" data-tab="daftar">Ajukan akun</a></p>
    </form>

    {{-- Form Ajukan Akun --}}
    <form id="form-daftar" method="POST" action="{{ route('admin.daftar') }}" @unless($tabDaftar) hidden @endunless>
        @csrf
        <input type="hidden" name="form" value="ajukan">
        <div>
            <label for="d_nama">Nama lengkap</label>
            <input type="text" id="d_nama" name="nama_lengkap" value="{{ old('nama_lengkap') }}">
            @if($e->has('nama_lengkap')) <small>{{ $e->first('nama_lengkap') }}</small> @endif
        </div>
        <div>
            <label for="d_hp">No. HP</label>
            <input type="tel" id="d_hp" name="no_hp" value="{{ old('no_hp') }}">
            @if($e->has('no_hp')) <small>{{ $e->first('no_hp') }}</small> @endif
        </div>
        <div>
            <label for="d_email">Email dinas</label>
            <input type="email" id="d_email" name="email" value="{{ $dariAjukan ? old('email') : '' }}">
            @if($e->has('email')) <small>{{ $e->first('email') }}</small> @endif
        </div>
        <div>
            <label for="d_bagian">Bagian</label>
            <input type="text" id="d_bagian" name="bagian" value="{{ old('bagian') }}">
            @if($e->has('bagian')) <small>{{ $e->first('bagian') }}</small> @endif
        </div>
        <div>
            <label for="d_sandi">Kata sandi</label>
            <input type="password" id="d_sandi" name="kata_sandi">
            <small>Minimal 8 karakter, kombinasi huruf dan angka.</small>
            @if($e->has('kata_sandi')) <small>{{ $e->first('kata_sandi') }}</small> @endif
        </div>
        <div>
            <label for="d_sandi2">Ulangi kata sandi</label>
            <input type="password" id="d_sandi2" name="kata_sandi_confirmation">
        </div>
        <label>
            <input type="checkbox" name="setuju" value="1" @checked(old('setuju'))>
            Saya setuju dengan <a href="#">Syarat &amp; Ketentuan</a> dan <a href="#">Kebijakan Privasi</a>
        </label>
        @if($e->has('setuju')) <small>{{ $e->first('setuju') }}</small> @endif
        <p>Akun petugas aktif setelah disetujui Administrator utama. Kami kabari saat akun sudah aktif.</p>
        <button type="submit">Ajukan Akun</button>
        <p>Sudah punya akun? <a href="#masuk" data-tab="masuk">Masuk</a></p>
    </form>

    <section>
        <h2>Satu tempat untuk semua pekerjaan admin</h2>
        <ul>
            <li>Validasi pesanan dan permohonan bibit</li>
            <li>Perbarui stok dan daftar harga</li>
            <li>Balas chat pelanggan</li>
            <li>Pantau transaksi dan pembayaran</li>
        </ul>
    </section>

    <a href="{{ route('beranda') }}">← Kembali ke toko</a>
</main>

<footer>© {{ date('Y') }} BBPTUHPT Baturraden</footer>

<script>
    (function () {
        function tampil(nama) {
            var daftar = nama === 'daftar';
            document.getElementById('form-daftar').hidden = !daftar;
            document.getElementById('form-masuk').hidden = daftar;
        }
        document.querySelectorAll('[data-tab]').forEach(function (el) {
            el.addEventListener('click', function (ev) {
                ev.preventDefault();
                tampil(el.dataset.tab);
            });
        });
        if (location.hash === '#daftar') { tampil('daftar'); }
    })();
</script>
</body>
</html>