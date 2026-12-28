<?php

namespace Tests\Feature\Pesanan;

use App\Models\Ekspedisi;
use App\Models\Pesanan;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Feature\Produk\BuatDataProduk;
use Tests\TestCase;

class EkspedisiTest extends TestCase
{
    use BuatDataProduk, RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
    }

    public function test_admin_menambah_dan_mengubah_layanan(): void
    {
        $this->actingAs($this->akun());

        $this->post(route('admin.ekspedisi.store'), ['kurir' => 'JNE', 'layanan' => 'REG', 'biaya' => 25000, 'status_aktif' => 1]);
        $eks = Ekspedisi::firstOrFail();

        $this->put(route('admin.ekspedisi.update', $eks), ['kurir' => 'JNE', 'layanan' => 'YES', 'biaya' => 40000, 'status_aktif' => 1]);
        $this->assertSame('YES', $eks->fresh()->layanan);
        $this->get(route('admin.ekspedisi.index'))->assertOk()->assertSee('YES');

        $this->delete(route('admin.ekspedisi.destroy', $eks));
        $this->assertDatabaseCount('ekspedisi', 0);
    }

    public function test_layanan_yang_sudah_dipakai_hanya_dinonaktifkan(): void
    {
        $eks = Ekspedisi::create(['kurir' => 'JNE', 'layanan' => 'REG', 'biaya' => 25000]);
        $admin = $this->akun();

        Pesanan::create([
            'no_pesanan' => 'ORD-UJI', 'id_pengguna' => $admin->id_pengguna, 'id_ekspedisi' => $eks->id_ekspedisi,
            'nama_penerima' => 'Budi', 'no_hp' => '08123', 'metode_pengiriman' => 'ekspedisi',
        ]);

        $this->actingAs($admin)->delete(route('admin.ekspedisi.destroy', $eks));
        $this->assertFalse($eks->fresh()->status_aktif);
    }
}