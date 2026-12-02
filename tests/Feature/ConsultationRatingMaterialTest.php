<?php

namespace Tests\Feature;

use App\Models\Consultation;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ConsultationRatingMaterialTest extends TestCase
{
    public function test_student_can_rate_a_completed_consultation_once(): void
    {
        $student = User::where('role', 'siswa')->firstOrFail();
        $teacher = User::where('role', 'guru')->firstOrFail();

        $consultation = Consultation::create([
            'student_id' => $student->id,
            'teacher_id' => $teacher->id,
            'subject' => 'Matematika',
            'topic' => 'Latihan Soal Rating',
            'description' => 'Konsultasi untuk menguji fitur rating.',
            'status' => 'selesai',
        ]);

        $response = $this->actingAs($student)->post("/siswa/konsultasi/{$consultation->id}/rating", [
            'rating' => 5,
            'review' => 'Penjelasan guru sangat jelas.',
        ]);
        $response->assertSessionHas('status');

        $this->assertDatabaseHas('consultation_ratings', [
            'consultation_id' => $consultation->id,
            'student_id' => $student->id,
            'rating' => 5,
        ]);

        $response = $this->actingAs($student)->get("/siswa/konsultasi/{$consultation->id}");
        $response->assertStatus(200);
        $response->assertSee('Penjelasan guru sangat jelas.');

        // Konsultasi yang sama tidak boleh diberi rating dua kali.
        $response = $this->actingAs($student)->post("/siswa/konsultasi/{$consultation->id}/rating", [
            'rating' => 4,
        ]);
        $response->assertSessionHasErrors('rating');

        $consultation->delete();
    }

    public function test_rating_is_rejected_when_consultation_is_not_finished(): void
    {
        $student = User::where('role', 'siswa')->firstOrFail();

        $consultation = Consultation::create([
            'student_id' => $student->id,
            'subject' => 'Fisika',
            'topic' => 'Latihan Soal Belum Selesai',
            'description' => 'Konsultasi ini masih menunggu.',
            'status' => 'menunggu',
        ]);

        $response = $this->actingAs($student)->post("/siswa/konsultasi/{$consultation->id}/rating", [
            'rating' => 5,
        ]);
        $response->assertSessionHasErrors('rating');

        $consultation->delete();
    }

    public function test_teacher_can_upload_and_delete_consultation_material(): void
    {
        Storage::fake('public');

        $teacher = User::where('role', 'guru')->firstOrFail();
        $student = User::where('role', 'siswa')->firstOrFail();

        $consultation = Consultation::create([
            'student_id' => $student->id,
            'teacher_id' => $teacher->id,
            'subject' => 'Matematika',
            'topic' => 'Latihan Soal Materi',
            'description' => 'Konsultasi untuk menguji fitur materi.',
            'status' => 'diproses',
        ]);

        $response = $this->actingAs($teacher)->post("/guru/konsultasi/{$consultation->id}/materi", [
            'title' => 'Ringkasan Materi',
            'description' => 'Materi pendukung konsultasi.',
            'file' => UploadedFile::fake()->create('materi.pdf', 100, 'application/pdf'),
        ]);
        $response->assertSessionHas('status');

        $material = $consultation->materials()->firstOrFail();
        Storage::disk('public')->assertExists($material->file_path);

        $response = $this->actingAs($teacher)->get("/guru/konsultasi/{$consultation->id}");
        $response->assertStatus(200);
        $response->assertSee('Ringkasan Materi');

        $response = $this->actingAs($student)->get("/siswa/konsultasi/{$consultation->id}");
        $response->assertStatus(200);
        $response->assertSee('Ringkasan Materi');

        $response = $this->actingAs($teacher)->delete("/guru/konsultasi/{$consultation->id}/materi/{$material->id}");
        $response->assertSessionHas('status');

        $this->assertDatabaseMissing('consultation_materials', ['id' => $material->id]);
        Storage::disk('public')->assertMissing($material->file_path);

        $consultation->delete();
    }
}
