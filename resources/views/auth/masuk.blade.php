@extends('layouts.app')
@section('judul', 'Masuk atau Daftar')
@section('kelasHero', 'gerbang')

@section('hero')
    <div class="page-title">
        <h1>Selamat Datang di BBPTUHPT</h1>
        <p>Masuk atau daftar dulu untuk melihat katalog, memesan, dan memantau pesananmu.</p>
    </div>
@endsection

@section('isi')
    @php
        $tabDaftar = $errors->hasBag('daftar');
        $e = $errors->getBag('daftar');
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

            <section id="panel-masuk" @if($tabDaftar) hidden @endif>
                <form action="{{ route('masuk') }}" method="POST">
                    @csrf
                    <div class="fld">
                        <label for="identitas">No. HP atau Email</label>
                        <input class="input" type="text" id="identitas" name="identitas" value="{{ old('identitas') }}" required>
                        @error('identitas') <small>{{ $message }}</small> @enderror
                    </div>
                    <div class="fld">
                        <label for="kata_sandi_masuk">Kata sandi</label>
                        <div class="pw"><input class="input" type="password" id="kata_sandi_masuk" name="kata_sandi" required><button type="button" class="eye" aria-label="Tampilkan kata sandi">@include('partials.ikon', ['n' => 'mata2'])</button></div>
                        @error('kata_sandi') <small>{{ $message }}</small> @enderror
                    </div>
                    <div class="rowb">
                        <label class="ck">
                            <input type="checkbox" name="remember" value="1">
                            <span>Ingat saya di perangkat ini</span>
                        </label>
                    </div>
                    <button type="submit" class="btn btn-p">Masuk</button>
                    <p class="swap">Belum punya akun? <a href="#daftar" data-tab="daftar">Daftar sekarang</a></p>
                </form>
            </section>

            <section id="panel-daftar" @unless($tabDaftar) hidden @endunless>
                <form action="{{ route('daftar') }}" method="POST">
                    @csrf
                    <div class="f2">
                        <div class="fld">
                            <label for="nama_lengkap">Nama lengkap</label>
                            <input class="input" type="text" id="nama_lengkap" name="nama_lengkap" value="{{ old('nama_lengkap') }}" required>
                            @if ($e->has('nama_lengkap')) <small>{{ $e->first('nama_lengkap') }}</small> @endif
                        </div>
                        <div class="fld">
                            <label for="no_hp">No. HP</label>
                            <input class="input" type="tel" id="no_hp" name="no_hp" value="{{ old('no_hp') }}" required>
                            @if ($e->has('no_hp')) <small>{{ $e->first('no_hp') }}</small> @endif
                        </div>
                    </div>
                    <div class="f2">
                        <div class="fld">
                            <label for="email_daftar">Email</label>
                            <input class="input" type="email" id="email_daftar" name="email" value="{{ old('email') }}" required>
                            @if ($e->has('email')) <small>{{ $e->first('email') }}</small> @endif
                        </div>
                        <div class="fld">
                            <label for="kota_kabupaten">Kota / Kabupaten</label>
                            <input class="input" type="text" id="kota_kabupaten" name="kota_kabupaten" value="{{ old('kota_kabupaten') }}" required>
                            @if ($e->has('kota_kabupaten')) <small>{{ $e->first('kota_kabupaten') }}</small> @endif
                        </div>
                    </div>
                    <div class="fld">
                        <label for="kata_sandi_daftar">Kata sandi</label>
                        <div class="pw"><input class="input" type="password" id="kata_sandi_daftar" name="kata_sandi" minlength="8" required><button type="button" class="eye" aria-label="Tampilkan kata sandi">@include('partials.ikon', ['n' => 'mata2'])</button></div>
                        <small class="hint">Minimal 8 karakter, kombinasi huruf dan angka.</small>
                        @if ($e->has('kata_sandi')) <small>{{ $e->first('kata_sandi') }}</small> @endif
                    </div>
                    <div class="fld">
                        <label for="kata_sandi_confirmation">Ulangi kata sandi</label>
                        <div class="pw"><input class="input" type="password" id="kata_sandi_confirmation" name="kata_sandi_confirmation" minlength="8" required><button type="button" class="eye" aria-label="Tampilkan kata sandi">@include('partials.ikon', ['n' => 'mata2'])</button></div>
                    </div>
                    <label class="ck">
                        <input type="checkbox" name="setuju" value="1" @checked(old('setuju'))>
                        <span>Saya setuju dengan <a href="#">Syarat &amp; Ketentuan</a> dan <a href="#">Kebijakan Privasi</a></span>
                    </label>
                    @if ($e->has('setuju')) <small>{{ $e->first('setuju') }}</small> @endif
                    <button type="submit" class="btn btn-p">Daftar</button>
                    <p class="swap">Sudah punya akun? <a href="#masuk" data-tab="masuk">Masuk</a></p>
                </form>
            </section>
        </div>

        <aside class="card aphoto">
            <div>
                <h3>Dengan akun, belanja jadi lebih mudah</h3>
                <div class="checks">
                    <div><i>✓</i>Pantau status pesanan kapan saja</div>
                    <div><i>✓</i>Simpan alamat pengiriman</div>
                    <div><i>✓</i>Lihat riwayat pesanan</div>
                    <div><i>✓</i>Chat admin lebih cepat</div>
                </div>
            </div>
        </aside>
    </div>

    <p class="guest">Cuma ingin lihat-lihat? <a href="{{ route('beranda') }}">Jelajahi katalog tanpa akun</a>. Untuk mengajukan permohonan atau memesan, kamu perlu masuk dulu.</p>

    <script>
        (function () {
            function tampil(nama) {
                var daftar = nama === 'daftar';
                document.getElementById('panel-daftar').hidden = !daftar;
                document.getElementById('panel-masuk').hidden = daftar;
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
            document.querySelectorAll('.pw .eye').forEach(function (b) {
                b.addEventListener('click', function () {
                    var i = b.previousElementSibling;
                    i.type = i.type === 'password' ? 'text' : 'password';
                });
            });
            if (location.hash === '#daftar') { tampil('daftar'); }
        })();
    </script>
@endsection