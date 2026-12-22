<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;

// Modul 1
class Pengguna extends Authenticatable
{
    protected $table = 'pengguna';
    protected $primaryKey = 'id_pengguna';
    public $timestamps = false;
    protected $rememberTokenName = '';

    protected $fillable = ['nama_lengkap', 'no_hp', 'email', 'kota_kabupaten', 'alamat', 'kata_sandi', 'peran', 'bagian', 'status_akun'];

    protected function casts(): array
    {
        return ['tanggal_daftar' => 'datetime', 'kata_sandi' => 'hashed'];
    }

    protected $hidden = ['kata_sandi'];

    public function getAuthPassword(): string
    {
        return $this->kata_sandi;
    }

    public function riwayatStokViaPetugas(): HasMany
    {
        return $this->hasMany(RiwayatStok::class, 'id_petugas', 'id_pengguna');
    }

    public function keranjang(): HasMany
    {
        return $this->hasMany(Keranjang::class, 'id_pengguna', 'id_pengguna');
    }

    public function pesanan(): HasMany
    {
        return $this->hasMany(Pesanan::class, 'id_pengguna', 'id_pengguna');
    }

    public function percakapan(): HasMany
    {
        return $this->hasMany(Percakapan::class, 'id_pengguna', 'id_pengguna');
    }

    public function pesanChatViaPengirim(): HasMany
    {
        return $this->hasMany(PesanChat::class, 'id_pengirim', 'id_pengguna');
    }

    public function permohonan(): HasMany
    {
        return $this->hasMany(Permohonan::class, 'id_pengguna', 'id_pengguna');
    }

    public function pembayaran(): HasMany
    {
        return $this->hasMany(Pembayaran::class, 'id_pengguna', 'id_pengguna');
    }

    public function pembayaranViaPetugas(): HasMany
    {
        return $this->hasMany(Pembayaran::class, 'id_petugas', 'id_pengguna');
    }

    public function suratBalasanViaPetugas(): HasMany
    {
        return $this->hasMany(SuratBalasan::class, 'id_petugas', 'id_pengguna');
    }

    public function koordinasiPetugasViaPetugas(): HasMany
    {
        return $this->hasMany(KoordinasiPetugas::class, 'id_petugas', 'id_pengguna');
    }
}
