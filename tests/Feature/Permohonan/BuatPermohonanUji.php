<?php

namespace Tests\Feature\Permohonan;

use App\Models\Kategori;
use App\Models\Pengguna;
use App\Models\Permohonan;
use App\Models\Produk;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Str;

trait BuatPermohonanUji
{
    protected function akun(string $peran = 'pelanggan'): Pengguna
    {
        return Pengguna::create([
            'nama_lengkap' => 'Uji '.$peran, 'no_hp' => '0812', 'email' => Str::random(8).'@uji.test',
            'kata_sandi' => 'rahasia123', 'peran' => $peran, 'status_akun' => 'aktif',
        ]);
    }

    protected function produk(string $satuan = 'ekor', int $stok = 5): Produk
    {
        return Produk::create([
            'id_kategori' => Kategori::create(['nama_kategori' => 'Uji'])->id_kategori,
            'sku' => Str::random(8), 'nama_produk' => 'Produk Uji', 'satuan' => $satuan,
            'stok' => $stok, 'cara_jual' => 'permohonan', 'status_aktif' => true,
        ]);
    }

    protected function pdf(string $nama = 'a.pdf'): UploadedFile
    {
        return UploadedFile::fake()->create($nama, 100, 'application/pdf');
    }

    protected function ajukan(Produk $produk, string $alur = 'bibit'): array
    {
        $pemohon = $this->akun();
        $this->actingAs($pemohon);

        $this->post(route("permohonan.{$alur}.syarat.simpan"), ['setuju' => 1]);
        $this->post(route("permohonan.{$alur}.data-diri.simpan"), [
            'no_hp' => '08123', 'alamat' => 'Jl. A', 'ktp' => $this->pdf('ktp.pdf'),
        ]);
        $this->post(route("permohonan.{$alur}.kelengkapan.simpan"), [
            'surat_permohonan' => $this->pdf(),
            'kandang' => [UploadedFile::fake()->create('k.jpg', 100, 'image/jpeg')],
        ]);
        $this->get(route("permohonan.{$alur}.pengajuan"))->assertOk();
        $this->post(route("permohonan.{$alur}.store"), [
            'id_produk' => $produk->id_produk, 'jumlah' => 2, 'jenis_kelamin' => 'betina', 'benar' => 1,
        ]);

        return [$pemohon, Permohonan::latest('id_permohonan')->first()];
    }

    protected function sampaiKontrak(Permohonan $p, Pengguna $admin, int $stok = 5): void
    {
        $this->actingAs($admin);
        $this->post(route('admin.permohonan.surat-balasan', $p), ['keputusan' => 'disetujui', 'tanggal_terbit' => now()->toDateString()]);
        $this->post(route('admin.permohonan.koordinasi', $p), ['stok_tersedia' => $stok, 'tanggal_pengambilan' => now()->addWeek()->toDateString()]);
        $this->post(route('admin.permohonan.kontrak', $p), ['nilai_kontrak' => 9000000, 'berkas' => $this->pdf()]);
    }
}