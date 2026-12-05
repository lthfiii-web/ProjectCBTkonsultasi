<?php

namespace Tests\Feature;

use App\Models\Consultation;
use App\Models\User;
use Tests\TestCase;

class ConsultationFlowTest extends TestCase
{
    public function test_student_and_teacher_consultation_lifecycle(): void
    {
        // 1. Ambil atau buat akun siswa dan guru
        $teacher = User::where('role', 'guru')->first();
        if (! $teacher) {
            $teacher = User::create([
                'name' => 'Budi Santoso, S.Pd',
                'email' => 'budi.guru@sekolah.sch.id',
                'role' => 'guru',
                'subject' => 'Matematika',
                'password' => 'guru123',
            ]);
        }

        $student = User::where('role', 'siswa')->first();
        if (! $student) {
            $student = User::create([
                'name' => 'Rian Pratama',
                'email' => 'rian.siswa@sekolah.sch.id',
                'role' => 'siswa',
                'kelas' => 'XI IPA 1',
                'password' => 'siswa123',
            ]);
        }

        // 2. Siswa membuka dashboard
        $response = $this->actingAs($student)->get('/siswa/dashboard');
        $response->assertStatus(200);
        $response->assertSee('Dashboard Siswa');

        // 3. Siswa membuat pengajuan konsultasi
        $response = $this->actingAs($student)->post('/siswa/konsultasi', [
            'teacher_id' => $teacher->id,
            'subject' => 'Matematika',
            'topic' => 'Turunan Fungsi Trigonometri',
            'description' => 'Bagaimana cara menyelesaikan turunan dengan aturan rantai?',
            'tanggal' => date('Y-m-d', strtotime('+2 days')),
            'tipe' => 'ketemu',
            'waktu' => '09:00',
            'tempat' => 'Ruang BK',
        ]);
        $response->assertRedirect('/siswa/dashboard');

        // Pastikan konsultasi tersimpan dengan status 'menunggu'
        $consultation = Consultation::where('student_id', $student->id)
            ->where('topic', 'Turunan Fungsi Trigonometri')
            ->first();
        $this->assertNotNull($consultation);
        $this->assertEquals('menunggu', $consultation->status);
        $this->assertEquals('ketemu', $consultation->tipe);

        // 4. Siswa membuka riwayat konsultasi
        $response = $this->actingAs($student)->get('/siswa/konsultasi');
        $response->assertStatus(200);
        $response->assertSee('Turunan Fungsi Trigonometri');

        // 5. Siswa melihat detail konsultasi
        $response = $this->actingAs($student)->get("/siswa/konsultasi/{$consultation->id}");
        $response->assertStatus(200);
        $response->assertSee('Detail Konsultasi');
        $response->assertSee('Menunggu');

        // 6. Guru membuka dashboard guru
        $response = $this->actingAs($teacher)->get('/guru/dashboard');
        $response->assertStatus(200);
        $response->assertSee('Dashboard Guru');
        $response->assertSee('Turunan Fungsi Trigonometri');

        // 7. Guru membuka daftar data konsultasi
        $response = $this->actingAs($teacher)->get('/guru/konsultasi');
        $response->assertStatus(200);
        $response->assertSee('Turunan Fungsi Trigonometri');

        // 8. Guru membuka detail konsultasi dan memproses (status diproses + beri catatan)
        $response = $this->actingAs($teacher)->get("/guru/konsultasi/{$consultation->id}");
        $response->assertStatus(200);
        $response->assertSee('Pertanyaan dari Siswa');

        $response = $this->actingAs($teacher)->post("/guru/konsultasi/{$consultation->id}", [
            'status' => 'diproses',
            'catatan' => 'Baik, kita jadwalkan sesi tatap muka hari Kamis jam 13.00.',
        ]);
        $response->assertSessionHas('status');

        $consultation->refresh();
        $this->assertEquals('diproses', $consultation->status);
        $this->assertEquals('Baik, kita jadwalkan sesi tatap muka hari Kamis jam 13.00.', $consultation->catatan);

        // 9. Guru menyelesaikan konsultasi (status selesai)
        $response = $this->actingAs($teacher)->post("/guru/konsultasi/{$consultation->id}", [
            'status' => 'selesai',
            'catatan' => 'Materi telah selesai dibahas pada sesi tatap muka. Sukses selalu!',
        ]);
        $response->assertSessionHas('status');

        $consultation->refresh();
        $this->assertEquals('selesai', $consultation->status);

        // 10. Siswa memeriksa kembali detail konsultasi untuk melihat catatan balasan guru
        $response = $this->actingAs($student)->get("/siswa/konsultasi/{$consultation->id}");
        $response->assertStatus(200);
        $response->assertSee('Selesai');
        $response->assertSee('Materi telah selesai dibahas pada sesi tatap muka. Sukses selalu!');

        // Bersihkan data uji coba
        $consultation->delete();
    }

    public function test_role_access_control(): void
    {
        $student = User::where('role', 'siswa')->first();
        $teacher = User::where('role', 'guru')->first();

        // Siswa dilarang masuk ke halaman guru
        $response = $this->actingAs($student)->get('/guru/dashboard');
        $response->assertStatus(403);

        $response = $this->actingAs($student)->get('/guru/konsultasi');
        $response->assertStatus(403);

        // Guru dilarang masuk ke halaman dashboard siswa
        $response = $this->actingAs($teacher)->get('/siswa/dashboard');
        $response->assertStatus(403);

        $response = $this->actingAs($teacher)->get('/siswa/konsultasi/create');
        $response->assertStatus(403);
    }

    public function test_consultation_subject_follows_selected_teacher(): void
    {
        $teacher = User::where('role', 'guru')->whereNotNull('subject')->firstOrFail();
        $student = User::where('role', 'siswa')->firstOrFail();

        $response = $this->actingAs($student)->post('/siswa/konsultasi', [
            'teacher_id' => $teacher->id,
            'subject' => 'Mapel Tidak Sesuai',
            'topic' => 'Cek Penyesuaian Guru',
            'description' => 'Menguji subject mengikuti guru.',
            'tipe' => 'materi',
        ]);

        $response->assertRedirect('/siswa/dashboard');

        $consultation = Consultation::where('student_id', $student->id)
            ->where('topic', 'Cek Penyesuaian Guru')
            ->latest('id')
            ->first();

        $this->assertNotNull($consultation);
        $this->assertSame($teacher->subject, $consultation->subject);
        $this->assertSame($teacher->id, $consultation->teacher_id);

        $consultation->delete();
    }
}
