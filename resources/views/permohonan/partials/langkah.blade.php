<ol class="pm-stepper">
    @foreach (['Syarat', 'Data Diri', 'Kelengkapan', 'Pengajuan'] as $n => $nama)
        <li class="{{ $n + 1 <= $aktif ? 'aktif' : '' }}"><b>{{ $n + 1 < $aktif ? '✓' : $n + 1 }}</b> {{ $nama }}</li>
    @endforeach
</ol>