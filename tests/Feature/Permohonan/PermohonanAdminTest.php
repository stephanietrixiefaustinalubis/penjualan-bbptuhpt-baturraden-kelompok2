<?php

namespace Tests\Feature\Permohonan;

use App\Enums\StatusPermohonan;
use App\Enums\TahapPermohonan;
use App\Models\Pembayaran;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PermohonanAdminTest extends TestCase
{
    use BuatPermohonanUji, RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('local');
    }

    public function test_alur_lengkap_sampai_selesai(): void
    {
        $produk = $this->produk();
        [$pemohon, $p] = $this->ajukan($produk);
        $admin = $this->akun('admin');
        $this->sampaiKontrak($p, $admin);
        $this->assertSame(TahapPermohonan::Kontrak, $p->fresh()->tahap);

        $this->actingAs($pemohon);
        $this->get(route('permohonan.show', $p))->assertOk()->assertSee('Saya Setuju Kontrak Ini');
        $this->post(route('permohonan.kontrak', $p));
        $this->assertSame(3, (int) $produk->fresh()->stok);
        $this->post(route('permohonan.bayar', $p), ['metode' => 'transfer', 'file_bukti' => $this->pdf()]);

       
        $this->actingAs($admin);
        $isian = ['jadwal' => now()->addWeek()->toDateTimeString(), 'lokasi' => 'Balai'];
        $this->post(route('admin.permohonan.serah-terima', $p), $isian)->assertSessionHas('galat');

        
        $this->post(route('admin.transaksi.verifikasi', Pembayaran::firstOrFail()));
        $this->post(route('admin.permohonan.serah-terima', $p), $isian);
        $this->actingAs($pemohon)->post(route('permohonan.serah-terima', $p));

        $this->assertSame(TahapPermohonan::Selesai, $p->fresh()->tahap);
        $this->assertSame(StatusPermohonan::Selesai, $p->fresh()->status);
    }

    public function test_pembayaran_tidak_bisa_dikirim_dua_kali(): void
    {
        [$pemohon, $p] = $this->ajukan($this->produk());
        $this->sampaiKontrak($p, $this->akun('admin'));
        $this->actingAs($pemohon)->post(route('permohonan.kontrak', $p));

        $this->post(route('permohonan.bayar', $p), ['metode' => 'cod'])->assertSessionHas('sukses');
        $this->post(route('permohonan.bayar', $p), ['metode' => 'cod'])->assertSessionHas('galat');
        $this->assertDatabaseCount('pembayaran', 1);
    }

    public function test_stok_kurang_menahan_tahap(): void
    {
        [, $p] = $this->ajukan($this->produk());
        $this->sampaiKontrak($p, $this->akun('admin'), 1);

        $this->assertSame(TahapPermohonan::SuratBalasan, $p->fresh()->tahap);
        $this->assertDatabaseCount('kontrak', 0);

        $this->post(route('admin.permohonan.koordinasi', $p), ['stok_tersedia' => 5, 'tanggal_pengambilan' => now()->addWeek()->toDateString()]);
        $this->assertDatabaseCount('koordinasi_petugas', 1);
        $this->assertSame(TahapPermohonan::Koordinasi, $p->fresh()->tahap);
    }

    public function test_penolakan_wajib_alasan(): void
    {
        [, $p] = $this->ajukan($this->produk());
        $this->actingAs($this->akun('admin'));
        $isian = ['keputusan' => 'ditolak', 'tanggal_terbit' => now()->toDateString()];

        $this->post(route('admin.permohonan.surat-balasan', $p), $isian)->assertSessionHasErrors('alasan');
        $this->post(route('admin.permohonan.surat-balasan', $p), $isian + ['alasan' => 'Berkas tidak sah']);
        $this->assertSame(StatusPermohonan::Ditolak, $p->fresh()->status);
    }

    public function test_petugas_tidak_boleh_memutuskan(): void
    {
        [, $p] = $this->ajukan($this->produk());
        $this->actingAs($this->akun('petugas'))
            ->post(route('admin.permohonan.surat-balasan', $p), ['keputusan' => 'disetujui', 'tanggal_terbit' => now()->toDateString()])
            ->assertForbidden();
    }

    public function test_halaman_admin_dan_unduh_berkas(): void
    {
        [, $p] = $this->ajukan($this->produk());
        $this->actingAs($this->akun('admin'));

        $this->get(route('admin.permohonan.index', ['tahap' => 'pengajuan']))->assertOk()->assertSee($p->no_permohonan);
        $this->get(route('admin.permohonan.show', $p))->assertOk();
        $this->get(route('admin.permohonan.berkas', $p->berkasPermohonan->first()))->assertOk();
    }
}