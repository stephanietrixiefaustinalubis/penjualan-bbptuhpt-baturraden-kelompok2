<?php

namespace App\Http\Controllers\Permohonan;

use App\Http\Controllers\Controller;
use App\Http\Requests\Permohonan\DataDiriBibitRequest;
use App\Http\Requests\Permohonan\KelengkapanBibitRequest;
use App\Http\Requests\Permohonan\PermohonanBibitRequest;
use App\Http\Requests\Permohonan\SetujuiSyaratRequest;
use App\Models\Produk;
use App\Services\Permohonan\BerkasSementara;
use App\Services\Permohonan\PermohonanService;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;

class PermohonanBibitController extends Controller
{
    private const KUNCI = 'permohonan_bibit';

    public function syarat(Request $request)
    {
        if ($request->filled('produk')) {
            session([self::KUNCI.'.id_produk' => (int) $request->query('produk')]);
        }

        return view('permohonan.bibit.syarat');
    }

    public function setujuiSyarat(SetujuiSyaratRequest $request)
    {
        session([self::KUNCI.'.setuju' => true]);

        return redirect()->route('permohonan.bibit.data-diri');
    }

    public function dataDiri()
    {
        if (! session(self::KUNCI.'.setuju')) {
            return redirect()->route('permohonan.bibit.syarat');
        }

        return view('permohonan.bibit.data_diri', [
            'pengguna' => auth()->user(),
            'produk' => $this->pilihan()->orderBy('nama_produk')->get(),
            
            'isian' => session(self::KUNCI, []) + session(self::KUNCI.'.awal', []),
        ]);
    }

    public function simpanDataDiri(DataDiriBibitRequest $request)
    {
        if (! session(self::KUNCI.'.setuju')) {
            return redirect()->route('permohonan.bibit.syarat');
        }

        $data = $request->validated();

        if (! $this->pilihan()->whereKey($data['id_produk'])->exists()) {
            return back()->withInput()->with('galat', 'Produk itu tidak bisa diajukan lewat alur bibit.');
        }

        // Tabel permohonan tidak punya kolom nomor HP dan alamat, jadi disimpan di akun.
        auth()->user()->update(Arr::only($data, ['no_hp', 'alamat']));

        foreach (Arr::except($data, ['no_hp', 'alamat']) as $kolom => $nilai) {
            session([self::KUNCI.".{$kolom}" => $nilai]);
        }

        return redirect()->route('permohonan.bibit.kelengkapan');
    }

    public function kelengkapan()
    {
        if (! session(self::KUNCI.'.jumlah')) {
            return redirect()->route('permohonan.bibit.data-diri');
        }

        return view('permohonan.bibit.kelengkapan', ['berkas' => session(self::KUNCI.'.berkas', [])]);
    }

    public function simpanKelengkapan(KelengkapanBibitRequest $request, BerkasSementara $sementara)
    {
        if (! session(self::KUNCI.'.jumlah')) {
            return redirect()->route('permohonan.bibit.data-diri');
        }

        foreach (['surat_permohonan', 'ktp', 'perkumpulan', 'kandang'] as $nama) {
            if ($request->hasFile($nama)) {
                $sementara->simpan(self::KUNCI, $nama, Arr::wrap($request->file($nama)));
            }
        }

        return redirect()->route('permohonan.bibit.pengajuan');
    }

    public function pengajuan()
    {
        if (! $this->lengkap()) {
            return redirect()->route('permohonan.bibit.kelengkapan');
        }

        return view('permohonan.bibit.pengajuan', [
            'isian' => session(self::KUNCI),
            'item' => $this->pilihan()->find(session(self::KUNCI.'.id_produk')),
            'pengguna' => auth()->user(),
        ]);
    }

    public function store(PermohonanBibitRequest $request, PermohonanService $service)
    {
        if (! $this->lengkap()) {
            return redirect()->route('permohonan.bibit.kelengkapan')->with('galat', 'Data belum lengkap.');
        }

        $isian = session(self::KUNCI);
        $produk = $this->pilihan()->find($isian['id_produk']);

        if (! $produk) {
            return redirect()->route('permohonan.bibit.data-diri')->with('galat', 'Produk sudah tidak tersedia.');
        }

        $permohonan = $service->buat([
            'id_pengguna' => auth()->id(),
            'id_produk' => $produk->id_produk,
            'jenis' => 'bibit',
            'jumlah' => $isian['jumlah'],
            'satuan' => 'ekor',
            'jenis_kelamin' => $isian['jenis_kelamin'],
            'umur' => $isian['umur'] ?? null,
            'catatan' => $isian['catatan'] ?? null,
        ], $isian['berkas']);

        session()->forget(self::KUNCI);

        return redirect()->route('permohonan.terkirim', $permohonan);
    }

    private function lengkap(): bool
    {
        $berkas = session(self::KUNCI.'.berkas', []);

        return session(self::KUNCI.'.jumlah')
            && isset($berkas['surat_permohonan'], $berkas['ktp'], $berkas['kandang']);
    }

    private function pilihan()
    {
        return Produk::where('cara_jual', 'permohonan')->where('status_aktif', true)->where('satuan', 'ekor');
    }
}