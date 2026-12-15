<?php

namespace Tests\Feature;

use App\Models\Kategori;
use App\Models\Pengaduan;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PengaduanMineTest extends TestCase
{
    use RefreshDatabase;

    public function test_student_only_sees_their_own_reports(): void
    {
        $student = User::factory()->create(['role' => 'siswa']);
        $otherStudent = User::factory()->create(['role' => 'siswa']);
        $kategori = Kategori::create([
            'name' => 'Fasilitas',
            'deskripsi' => 'Laporan fasilitas sekolah',
        ]);

        Pengaduan::create([
            'user_id' => $student->id,
            'kategori_id' => $kategori->id,
            'judul' => 'Kursi kelas rusak',
            'isi' => 'Kursi di kelas perlu diperbaiki.',
            'jenis' => 'keluhan',
            'status' => 'diproses',
        ]);

        Pengaduan::create([
            'user_id' => $otherStudent->id,
            'kategori_id' => $kategori->id,
            'judul' => 'Laporan milik siswa lain',
            'isi' => 'Isi laporan pribadi.',
            'jenis' => 'laporan',
            'status' => 'baru',
        ]);

        $this->actingAs($student)
            ->get(route('pengaduan.mine'))
            ->assertOk()
            ->assertSee('Kursi kelas rusak')
            ->assertSee('Diproses')
            ->assertDontSee('Laporan milik siswa lain');
    }

    public function test_student_without_reports_sees_a_create_prompt(): void
    {
        $student = User::factory()->create(['role' => 'siswa']);

        $this->actingAs($student)
            ->get(route('pengaduan.mine'))
            ->assertOk()
            ->assertSee('Belum ada pengaduan')
            ->assertSee('Buat pengaduan pertama');
    }
}
