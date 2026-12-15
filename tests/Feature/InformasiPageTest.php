<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class InformasiPageTest extends TestCase
{
    use RefreshDatabase;

    public function test_information_pages_are_available_and_linked_from_the_footer(): void
    {
        $student = User::factory()->create(['role' => 'siswa']);

        $this->actingAs($student)
            ->get(route('informasi.tentang'))
            ->assertOk()
            ->assertSee('Tentang SiSpeak')
            ->assertSee(route('informasi.tentang'))
            ->assertSee(route('informasi.kontak'))
            ->assertSee(route('informasi.bantuan'));

        $this->get(route('informasi.kontak'))
            ->assertOk()
            ->assertSee('Hubungi via WhatsApp')
            ->assertSee('https://wa.me/6282336646213');

        $this->get(route('informasi.bantuan'))
            ->assertOk()
            ->assertSee('Cara membuat dan memantau pengaduan')
            ->assertSee(route('informasi.kontak'));
    }
}
