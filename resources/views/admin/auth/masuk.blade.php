<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Masuk dan Daftar Admin · BBPTUHPT</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/pelanggan.css') }}">
</head>
<body>
<header class="hero utama">
    <div class="wrap wadah">
        <div class="nav gate-nav">
            <a class="brand gate-brand" href="{{ route('admin.masuk') }}">
                <span class="mark"><img src="{{ asset('img/logo.png') }}" alt="Logo" width="64"></span>
                <span class="bn">BBPTUHPT<small>Ruang Pengelola</small></span>
            </a>
        </div>
        <div class="page-title">
            <h1>Ruang Pengelola BBPTUHPT</h1>
            <p>Masuk untuk mengelola pesanan, permohonan bibit, stok, harga, dan percakapan pelanggan.</p>
        </div>
    </div>
</header>

<main class="wrap main naik">
    @php
        $tabDaftar = $errors->hasBag('daftar');
        $e = $errors->getBag('daftar');
        // old('form') === 'ajukan' berarti isian lama berasal dari form Ajukan Akun.
        $dariAjukan = old('form') === 'ajukan';
    @endphp

    <div class="auth">
        <div class="card form authform">
            @if (session('status'))
                <div class="sukses" role="status">{{ session('status') }}</div>
            @endif

            <div class="tabs">
                <button type="button" class="tab {{ $tabDaftar ? '' : 'on' }}" data-tab="masuk">Masuk</button>
                <button type="button" class="tab {{ $tabDaftar ? 'on' : '' }}" data-tab="daftar">Daftar</button>
            </div>

            <section id="form-masuk" @if($tabDaftar) hidden @endif>
                <form method="POST" action="{{ route('admin.masuk.proses') }}">
                    @csrf
                    <div class="fld">
                        <label for="email">Email</label>
                        <input class="input" type="text" id="email" name="email" value="{{ $dariAjukan ? '' : old('email') }}" autofocus>
                        @error('email') <small>{{ $message }}</small> @enderror
                    </div>
                    <div class="fld">
                        <label for="kata_sandi">Kata sandi</label>
                        <input class="input" type="password" id="kata_sandi" name="kata_sandi">
                        @error('kata_sandi') <small>{{ $message }}</small> @enderror
                    </div>
                    <label class="ck">
                        <input type="checkbox" name="remember" value="1">
                        <span>Ingat saya di perangkat ini</span>
                    </label>
                    <button type="submit" class="btn btn-p">Masuk</button>
                    <p class="swap">Belum punya akun petugas? <a href="#daftar" data-tab="daftar">Ajukan akun</a></p>
                </form>
            </section>

            <section id="form-daftar" @unless($tabDaftar) hidden @endunless>
                <form method="POST" action="{{ route('admin.daftar') }}">
                    @csrf
                    <input type="hidden" name="form" value="ajukan">
                    <div class="f2">
                        <div class="fld">
                            <label for="d_nama">Nama lengkap</label>
                            <input class="input" type="text" id="d_nama" name="nama_lengkap" value="{{ old('nama_lengkap') }}">
                            @if ($e->has('nama_lengkap')) <small>{{ $e->first('nama_lengkap') }}</small> @endif
                        </div>
                        <div class="fld">
                            <label for="d_hp">No. HP</label>
                            <input class="input" type="tel" id="d_hp" name="no_hp" value="{{ old('no_hp') }}">
                            @if ($e->has('no_hp')) <small>{{ $e->first('no_hp') }}</small> @endif
                        </div>
                    </div>
                    <div class="f2">
                        <div class="fld">
                            <label for="d_email">Email dinas</label>
                            <input class="input" type="email" id="d_email" name="email" value="{{ $dariAjukan ? old('email') : '' }}">
                            @if ($e->has('email')) <small>{{ $e->first('email') }}</small> @endif
                        </div>
                        <div class="fld">
                            <label for="d_bagian">Bagian</label>
                            <input class="input" type="text" id="d_bagian" name="bagian" value="{{ old('bagian') }}">
                            @if ($e->has('bagian')) <small>{{ $e->first('bagian') }}</small> @endif
                        </div>
                    </div>
                    <div class="fld">
                        <label for="d_sandi">Kata sandi</label>
                        <input class="input" type="password" id="d_sandi" name="kata_sandi">
                        <small class="hint">Minimal 8 karakter, kombinasi huruf dan angka.</small>
                        @if ($e->has('kata_sandi')) <small>{{ $e->first('kata_sandi') }}</small> @endif
                    </div>
                    <div class="fld">
                        <label for="d_sandi2">Ulangi kata sandi</label>
                        <input class="input" type="password" id="d_sandi2" name="kata_sandi_confirmation">
                    </div>
                    <label class="ck">
                        <input type="checkbox" name="setuju" value="1" @checked(old('setuju'))>
                        <span>Saya setuju dengan <a href="#">Syarat &amp; Ketentuan</a> dan <a href="#">Kebijakan Privasi</a></span>
                    </label>
                    @if ($e->has('setuju')) <small>{{ $e->first('setuju') }}</small> @endif
                    <p class="note">Akun petugas aktif setelah disetujui Administrator utama. Kami kabari saat akun sudah aktif.</p>
                    <button type="submit" class="btn btn-p">Ajukan Akun</button>
                    <p class="swap">Sudah punya akun? <a href="#masuk" data-tab="masuk">Masuk</a></p>
                </form>
            </section>
        </div>

        <aside class="card aphoto admin">
            <div>
                <h3>Satu tempat untuk semua pekerjaan admin</h3>
                <div class="checks">
                    <div><i>✓</i>Validasi pesanan dan permohonan bibit</div>
                    <div><i>✓</i>Perbarui stok dan daftar harga</div>
                    <div><i>✓</i>Balas chat pelanggan</div>
                    <div><i>✓</i>Pantau transaksi dan pembayaran</div>
                </div>
            </div>
        </aside>
    </div>

    <p class="guest"><a href="{{ route('beranda') }}">← Kembali ke toko</a></p>
</main>

<footer class="foot"><div class="copy">© {{ date('Y') }} BBPTUHPT Baturraden</div></footer>

<script>
    (function () {
        function tampil(nama) {
            var daftar = nama === 'daftar';
            document.getElementById('form-daftar').hidden = !daftar;
            document.getElementById('form-masuk').hidden = daftar;
            document.querySelectorAll('.tab').forEach(function (t) {
                t.classList.toggle('on', t.dataset.tab === nama);
            });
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
