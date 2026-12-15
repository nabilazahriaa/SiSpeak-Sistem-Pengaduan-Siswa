<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PengaduanSearchBarTest extends TestCase
{
    use RefreshDatabase;

    public function test_search_and_filter_bar_is_always_visible_on_the_feed(): void
    {
        $student = User::factory()->create(['role' => 'siswa']);

        $this->actingAs($student)
            ->get(route('pengaduan.index'))
            ->assertOk()
            ->assertSee('class="search-row feed-search-row"', false)
            ->assertSee('Cari pengaduan...')
            ->assertSee('Semua Kategori')
            ->assertSee('Semua Status')
            ->assertDontSee('>Cari</span>', false);
    }
}
