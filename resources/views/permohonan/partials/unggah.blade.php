{{-- Kotak unggah berkas. $nama, $label, $wajib, $sudah (nama berkas lama), $ket, $terima, $banyak --}}
<div class="fld">
    <label>{{ $label }} <span class="rq">{{ $wajib ? '*' : '' }}</span></label>
    <div class="upz {{ $sudah ? 'done' : '' }}">
        <div class="ic"><span class="i-ok">@include('partials.ikon', ['n' => 'centang'])</span><span class="i-up">@include('partials.ikon', ['n' => 'unggah'])</span></div>
        <div class="tx"><b data-nama>{{ $sudah ?: 'Pilih file untuk diunggah' }}</b><small>{{ $ket }}</small></div>
        <label class="btn btn-o btn-s">
            <span data-tombol>{{ $sudah ? 'Ganti File' : 'Pilih File' }}</span>
            <input type="file" class="sr-only" name="{{ $nama }}{{ ! empty($banyak) ? '[]' : '' }}" accept="{{ $terima }}" @if (! empty($banyak)) multiple @endif
                onchange="var k=this.closest('.upz');if(this.files.length){k.classList.add('done');k.querySelector('[data-nama]').textContent=Array.prototype.map.call(this.files,function(f){return f.name}).join(', ');k.querySelector('[data-tombol]').textContent='Ganti File'}">
        </label>
    </div>
</div>