<?php

namespace Tests\Feature\Pengguna;

use App\Models\Percakapan;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Concerns\BuatPengguna;
use Tests\TestCase;

// Chat pelanggan dan chat admin 
class ChatTest extends TestCase
{
    use BuatPengguna, RefreshDatabase;

    public function test_pelanggan_bisa_membuka_halaman_chat(): void
    {
        $this->actingAs($this->buatPelanggan())
            ->get(route('chat.index'))
            ->assertOk();
    }

    public function test_tamu_diarahkan_ke_masuk(): void
    {
        $respons = $this->get(route('chat.index'))->assertRedirect();
        $this->assertContains(parse_url($respons->headers->get('Location'), PHP_URL_PATH), ['/masuk', '/login']);
    }

    public function test_pesan_pelanggan_tersimpan(): void
    {
        $pelanggan = $this->buatPelanggan();

        $this->actingAs($pelanggan)
            ->post(route('chat.store'), ['isi' => 'Halo, stok susu masih ada?'])
            ->assertRedirect(route('chat.index'));

        $this->assertDatabaseHas('pesan_chat', [
            'id_pengirim' => $pelanggan->id_pengguna,
            'isi' => 'Halo, stok susu masih ada?',
        ]);
    }

    public function test_satu_pelanggan_hanya_punya_satu_percakapan_umum(): void
    {
        $pelanggan = $this->buatPelanggan();

        $this->actingAs($pelanggan)->post(route('chat.store'), ['isi' => 'Pesan satu']);
        $this->actingAs($pelanggan)->post(route('chat.store'), ['isi' => 'Pesan dua']);

        $this->assertSame(1, Percakapan::where('id_pengguna', $pelanggan->id_pengguna)->count());
    }

    public function test_pesan_kosong_ditolak(): void
    {
        $this->actingAs($this->buatPelanggan())
            ->post(route('chat.store'), ['isi' => ''])
            ->assertSessionHasErrors('isi');
    }

    public function test_admin_melihat_daftar_membuka_dan_membalas_chat(): void
    {
        $pelanggan = $this->buatPelanggan(['nama_lengkap' => 'Siti Rahma']);
        $this->actingAs($pelanggan)->post(route('chat.store'), ['isi' => 'Halo admin']);
        $percakapan = Percakapan::where('id_pengguna', $pelanggan->id_pengguna)->firstOrFail();

        $admin = $this->buatAdmin();

        $this->actingAs($admin)->get(route('admin.chat.index'))
            ->assertOk()
            ->assertSee('Siti Rahma')
            ->assertSee('Halo admin');

        $this->actingAs($admin)->get(route('admin.chat.show', $percakapan))
            ->assertOk()
            ->assertSee('Halo admin');

        $this->actingAs($admin)
            ->post(route('admin.chat.store', $percakapan), ['isi' => 'Halo Siti, stok masih ada.'])
            ->assertRedirect(route('admin.chat.show', $percakapan));

        $this->assertDatabaseHas('pesan_chat', [
            'id_percakapan' => $percakapan->id_percakapan,
            'id_pengirim' => $admin->id_pengguna,
            'isi' => 'Halo Siti, stok masih ada.',
        ]);
    }

    public function test_membuka_percakapan_menandai_pesan_pelanggan_terbaca(): void
    {
        $pelanggan = $this->buatPelanggan();
        $this->actingAs($pelanggan)->post(route('chat.store'), ['isi' => 'Tolong dibalas']);
        $percakapan = Percakapan::where('id_pengguna', $pelanggan->id_pengguna)->firstOrFail();

        $this->assertDatabaseHas('pesan_chat', ['id_percakapan' => $percakapan->id_percakapan, 'dibaca' => false]);

        $this->actingAs($this->buatAdmin())->get(route('admin.chat.show', $percakapan))->assertOk();

        $this->assertDatabaseHas('pesan_chat', ['id_percakapan' => $percakapan->id_percakapan, 'isi' => 'Tolong dibalas', 'dibaca' => true]);
    }

    public function test_pelanggan_tidak_bisa_membuka_chat_admin(): void
    {
        $respons = $this->actingAs($this->buatPelanggan())->get(route('admin.chat.index'));

        $this->assertNotSame(200, $respons->getStatusCode());
    }

    public function test_halaman_chat_admin_tidak_error_saat_belum_ada_percakapan(): void
    {
        $this->actingAs($this->buatAdmin())
            ->get(route('admin.chat.index'))
            ->assertOk();
    }
}