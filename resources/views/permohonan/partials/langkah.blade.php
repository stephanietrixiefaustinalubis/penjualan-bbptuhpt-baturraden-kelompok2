<ol class="stepper card">
    @foreach (['Syarat & Ketentuan', 'Data Diri', 'Kelengkapan Data', 'Pengajuan'] as $n => $nama)
        @php($kelas = $n + 1 < $aktif ? 'done' : ($n + 1 === $aktif ? 'cur' : ''))
        @if ($n)<li class="sline {{ $n + 1 <= $aktif ? 'fill' : '' }}" aria-hidden="true"></li>@endif
        <li class="st {{ $kelas }}"><span class="sd {{ $kelas }}">@if ($kelas === 'done') @include('partials.ikon', ['n' => 'centang']) @else {{ $n + 1 }} @endif</span><span class="sl">{{ $nama }}</span></li>
    @endforeach
</ol>