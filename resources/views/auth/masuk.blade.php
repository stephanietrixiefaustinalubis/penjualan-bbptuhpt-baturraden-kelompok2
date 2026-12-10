@extends('layouts.app')
@section('judul', 'Masuk atau Daftar')
@section('isi')

    <h1>Selamat Datang di BBPTUHPT</h1>
    <p>Masuk atau daftar dulu untuk melihat katalog, memesan, dan memantau pesananmu.</p>

    {{-- Pesan sukses atau keluar. Hapus blok ini kalau layouts.app sudah menampilkan session('status') --}}
    @if (session('status'))
        <div role="status">{{ session('status') }}</div>
    @endif

    @php $tabDaftar = $errors->hasBag('daftar'); @endphp
    @php $e = $errors->getBag('daftar'); @endphp

    <div>
        <button type="button" data-tab="masuk">Masuk</button>
        <button type="button" data-tab="daftar">Daftar</button>
    </div>

    {{-- Form Masuk --}}
    <section id="panel-masuk" @if($tabDaftar) hidden @endif>
        <h2>Masuk</h2>

        <form action="{{ route('masuk') }}" method="POST">
            @csrf

            <div class="kolom">
                <label for="identitas">No. HP atau Email</label>
                <input type="text" id="identitas" name="identitas" value="{{ old('identitas') }}" required>
                @error('identitas') <small>{{ $message }}</small> @enderror
            </div>

            <div class="kolom">
                <label for="kata_sandi_masuk">Kata sandi</label>
                <input type="password" id="kata_sandi_masuk" name="kata_sandi" required>
                @error('kata_sandi') <small>{{ $message }}</small> @enderror
            </div>

            <label>
                <input type="checkbox" name="remember" value="1">
                Ingat saya di perangkat ini
            </label>

            <button type="submit" class="tombol">Masuk</button>

            <p>Belum punya akun? <a href="#daftar" data-tab="daftar">Daftar sekarang</a></p>
        </form>
    </section>

    {{-- Form Daftar --}}
    <section id="panel-daftar" @unless($tabDaftar) hidden @endunless>
        <h2>Daftar</h2>

        <form action="{{ route('daftar') }}" method="POST">
            @csrf

            <div class="kolom">
                <label for="nama_lengkap">Nama lengkap</label>
                <input type="text" id="nama_lengkap" name="nama_lengkap" value="{{ old('nama_lengkap') }}" required>
                @if($e->has('nama_lengkap')) <small>{{ $e->first('nama_lengkap') }}</small> @endif
            </div>

            <div class="kolom">
                <label for="no_hp">No. HP</label>
                <input type="tel" id="no_hp" name="no_hp" value="{{ old('no_hp') }}" required>
                @if($e->has('no_hp')) <small>{{ $e->first('no_hp') }}</small> @endif
            </div>

            <div class="kolom">
                <label for="email_daftar">Email (opsional)</label>
                <input type="email" id="email_daftar" name="email" value="{{ old('email') }}">
                @if($e->has('email')) <small>{{ $e->first('email') }}</small> @endif
            </div>

            <div class="kolom">
                <label for="kota_kabupaten">Kota / Kabupaten</label>
                <input type="text" id="kota_kabupaten" name="kota_kabupaten" value="{{ old('kota_kabupaten') }}" required>
                @if($e->has('kota_kabupaten')) <small>{{ $e->first('kota_kabupaten') }}</small> @endif
            </div>

            <div class="kolom">
                <label for="kata_sandi_daftar">Kata sandi</label>
                <input type="password" id="kata_sandi_daftar" name="kata_sandi" minlength="8" required>
                <small>Minimal 8 karakter, kombinasi huruf dan angka.</small>
                @if($e->has('kata_sandi')) <small>{{ $e->first('kata_sandi') }}</small> @endif
            </div>

            <div class="kolom">
                <label for="kata_sandi_confirmation">Ulangi kata sandi</label>
                <input type="password" id="kata_sandi_confirmation" name="kata_sandi_confirmation" minlength="8" required>
            </div>

            <label>
                <input type="checkbox" name="setuju" value="1" @checked(old('setuju'))>
                Saya setuju dengan <a href="#">Syarat &amp; Ketentuan</a> dan <a href="#">Kebijakan Privasi</a>
            </label>
            @if($e->has('setuju')) <small>{{ $e->first('setuju') }}</small> @endif

            <button type="submit" class="tombol">Daftar</button>

            <p>Sudah punya akun? <a href="#masuk" data-tab="masuk">Masuk</a></p>
        </form>
    </section>

    <aside>
        <h2>Dengan akun, belanja jadi lebih mudah</h2>
        <ul>
            <li>Pantau status pesanan kapan saja</li>
            <li>Simpan alamat pengiriman</li>
            <li>Lihat riwayat pesanan</li>
            <li>Chat admin lebih cepat</li>
        </ul>
        <p>Cuma ingin lihat-lihat? <a href="{{ route('beranda') }}">Jelajahi katalog tanpa akun</a>. Untuk memesan, kamu perlu masuk dulu.</p>
    </aside>

    <script>
        (function () {
            function tampil(nama) {
                var daftar = nama === 'daftar';
                document.getElementById('panel-daftar').hidden = !daftar;
                document.getElementById('panel-masuk').hidden = daftar;
            }
            document.querySelectorAll('[data-tab]').forEach(function (el) {
                el.addEventListener('click', function (ev) {
                    ev.preventDefault();
                    tampil(el.dataset.tab);
                });
            });
            // Navbar "Daftar" mengarah ke /masuk#daftar
            if (location.hash === '#daftar') { tampil('daftar'); }
        })();
    </script>

@endsection