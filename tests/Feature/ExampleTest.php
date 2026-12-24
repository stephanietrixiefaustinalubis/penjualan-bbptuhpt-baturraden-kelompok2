<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;  // tanda // di depan sudah dibuang
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;  // buat tabel dulu sebelum tes jalan

    /**
     * A basic test example.
     */
    public function test_the_application_returns_a_successful_response(): void
    {
        $response = $this->get('/');     // buka halaman depan

        $response->assertStatus(200);    // harus berhasil dibuka
    }
}