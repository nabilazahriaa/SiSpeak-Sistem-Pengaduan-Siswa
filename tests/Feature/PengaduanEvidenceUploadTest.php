<?php

namespace Tests\Feature;

use App\Models\Kategori;
use App\Models\Pengaduan;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PengaduanEvidenceUploadTest extends TestCase
{
    use RefreshDatabase;

    public function test_student_can_upload_a_pdf_as_report_evidence(): void
    {
        $pengaduan = $this->submitEvidence('bukti.pdf', 'application/pdf');

        $this->assertStringEndsWith('.pdf', $pengaduan->bukti);
        $this->get(route('pengaduan.show', $pengaduan))
            ->assertOk()
            ->assertSee('Buka bukti PDF');
    }

    public function test_student_can_upload_an_mp4_video_as_report_evidence(): void
    {
        $pengaduan = $this->submitEvidence('bukti.mp4', 'video/mp4');

        $this->assertStringEndsWith('.mp4', $pengaduan->bukti);
        $this->get(route('pengaduan.show', $pengaduan))
            ->assertOk()
            ->assertSee('<video class="thread-video" controls preload="metadata">', false);
    }

    private function submitEvidence(string $filename, string $mimeType): Pengaduan
    {
        Storage::fake('public');

        $student = User::factory()->create(['role' => 'siswa']);
        $kategori = Kategori::create([
            'name' => 'Fasilitas',
            'deskripsi' => 'Laporan fasilitas sekolah',
        ]);

        $response = $this->actingAs($student)->post(route('pengaduan.store'), [
            'judul' => 'Laporan fasilitas sekolah',
            'isi' => 'Mohon perbaiki fasilitas kelas.',
            'kategori_id' => $kategori->id,
            'jenis' => 'laporan',
            'bukti' => UploadedFile::fake()->create($filename, 100, $mimeType),
        ]);

        $response->assertRedirect(route('pengaduan.index'));
        $response->assertSessionHasNoErrors();

        $pengaduan = Pengaduan::where('user_id', $student->id)->firstOrFail();
        $this->assertNotNull($pengaduan->bukti);
        Storage::disk('public')->assertExists($pengaduan->bukti);

        return $pengaduan;
    }
}
