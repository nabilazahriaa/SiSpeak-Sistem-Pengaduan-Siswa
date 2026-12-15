<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class UserIndexTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_view_and_filter_the_user_index(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        User::factory()->create([
            'name' => 'Siswa Tercari',
            'email' => 'siswa@example.com',
            'role' => 'siswa',
        ]);
        User::factory()->create([
            'name' => 'Admin Lain',
            'email' => 'admin@example.com',
            'role' => 'admin',
        ]);

        $this->actingAs($admin)
            ->get(route('admin.user.index', ['search' => 'Siswa', 'role' => 'siswa']))
            ->assertOk()
            ->assertSee('Total User')
            ->assertSee('title="3"', false)
            ->assertSee('Siswa Tercari')
            ->assertDontSee('Admin Lain');
    }
}
