{{-- 20-admin-keluar-konfirmasi --}}
<form action="{{ route('admin.keluar') }}" method="POST" style="padding:14px 18px"
      onsubmit="return confirm('Yakin mau keluar dari panel admin?')">
    @csrf
    <button type="submit" class="tombol" style="background:rgba(255,255,255,.18);width:100%">Keluar</button>
</form>
