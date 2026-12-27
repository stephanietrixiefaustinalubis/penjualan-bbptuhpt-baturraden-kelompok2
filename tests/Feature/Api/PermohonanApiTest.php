<?php

namespace Tests\Feature\Api;

use App\Models\Permohonan;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\Feature\Permohonan\BuatPermohonanUji;
use Tests\TestCase;

class PermohonanApiTest extends TestCase
{
    use BuatPermohonanUji, RefreshDatabase;

    public function test_api_hanya_memberi_data_milik_sendiri(): void
    {
        Storage::fake('local');
        [$pemohon, $p] = $this->ajukan($this->produk());
        $lain = $this->akun();
        auth()->logout();

        $this->getJson('/api/permohonan')->assertStatus(401);

        $this->getJson('/api/permohonan', $this->basic($pemohon->email))->assertOk()->assertJsonPath('jumlah', 1);
        $this->getJson('/api/permohonan', $this->basic($lain->email))->assertOk()->assertJsonPath('jumlah', 0);
        $this->getJson("/api/permohonan/{$p->id_permohonan}", $this->basic($lain->email))->assertNotFound();
        $this->getJson('/api/permohonan?status=asal', $this->basic($pemohon->email))->assertStatus(422);
    }

    public function test_pelanggan_ubah_dan_admin_hapus(): void
    {
        Storage::fake('local');
        [$pemohon, $p] = $this->ajukan($this->produk());

        $this->get(route('permohonan.edit', $p))->assertOk();
        $this->put(route('permohonan.update', $p), ['jumlah' => 3])->assertRedirect();
        $this->assertSame(3, (int) $p->fresh()->jumlah);

        $admin = $this->akun('admin');
        $this->actingAs($admin)->delete(route('admin.permohonan.destroy', $p))->assertSessionHasErrors('hapus');

        $this->actingAs($pemohon)->post(route('permohonan.batal', $p));
        $this->get(route('permohonan.edit', $p))->assertForbidden();

        $this->actingAs($admin)->get(route('admin.permohonan.show', $p))->assertSee('Hapus permohonan');
        $this->delete(route('admin.permohonan.destroy', $p))->assertRedirect(route('admin.permohonan.index'));
        $this->assertSame(0, Permohonan::count());
    }

    private function basic(string $email): array
    {
        return ['Authorization' => 'Basic '.base64_encode($email.':rahasia123')];
    }
}