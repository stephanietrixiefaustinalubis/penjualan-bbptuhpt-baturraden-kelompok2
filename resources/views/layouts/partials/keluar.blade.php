<form action="{{ route('keluar') }}" method="POST"
      onsubmit="return confirm('Yakin mau keluar dari akun?')">
    @csrf
    <button type="submit">Keluar</button>
</form>
