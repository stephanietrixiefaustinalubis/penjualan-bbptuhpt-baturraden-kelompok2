<form action="{{ route('admin.keluar') }}" method="POST" style="display:inline"
      onsubmit="return confirm('Yakin mau keluar dari panel admin?')">
    @csrf
    <button type="submit">Keluar</button>
</form>
