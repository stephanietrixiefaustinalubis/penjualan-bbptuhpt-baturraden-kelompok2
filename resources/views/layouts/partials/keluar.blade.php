{{-- 00-keluar-konfirmasi. Konfirmasi dulu sebelum keluar. --}}
<form action="{{ route('keluar') }}" method="POST" style="display:inline"
      onsubmit="return confirm('Yakin mau keluar dari akun?')">
    @csrf
    <button type="submit" class="tombol" style="background:transparent;padding:0;text-decoration:underline">Keluar</button>
</form>
