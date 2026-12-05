<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class TeacherConsultationController extends Controller
{
    public function index(Request $request): View
    {
        $teacher = $request->user();

        if ($teacher->role !== 'guru') {
            abort(403);
        }

        // Hitung jumlah konsultasi untuk setiap status.
        $totalConsultations = $teacher->taughtConsultations()->count();
        $waitingCount = $teacher->taughtConsultations()->where('status', 'menunggu')->count();
        $processingCount = $teacher->taughtConsultations()->where('status', 'diproses')->count();
        $completedCount = $teacher->taughtConsultations()->where('status', 'selesai')->count();

        $consultations = $teacher->taughtConsultations()
            ->with('student')
            ->latest()
            ->limit(5)
            ->get();

        return view('dashboard.guru', [
            'totalConsultations' => $totalConsultations,
            'waitingCount' => $waitingCount,
            'processingCount' => $processingCount,
            'completedCount' => $completedCount,
            'consultations' => $consultations,
        ]);
    }

    public function list(Request $request): View
    // Fungsi ini menampilkan daftar konsultasi yang ditangani guru yang sedang login.
    {
        $teacher = $request->user();
        if ($teacher->role !== 'guru') {
            abort(403);
        }

        $query = $teacher->taughtConsultations()->with('student');

        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }

        if ($request->filled('search')) {
            $search = $request->input('search');
            // Cari berdasarkan topik, mapel, atau nama siswa.
            $query->where(function ($q) use ($search) {
                $q->where('topic', 'like', "%{$search}%")
                    ->orWhere('subject', 'like', "%{$search}%")
                    ->orWhereHas('student', function ($sub) use ($search) {
                        $sub->where('name', 'like', "%{$search}%");
                    });
            });
        }

        $consultations = $query->latest()->get();

        return view('guru.consultations.index', [
            'consultations' => $consultations,
            'currentStatus' => $request->input('status'),
            'currentSearch' => $request->input('search'),
        ]);
    }

    public function show(Request $request, $id): View
    // Guru membuka konsultasi untuk melihat isinya dan chat dengan siswa.
    {
        $teacher = $request->user();
        if ($teacher->role !== 'guru') {
            abort(403);
        }

        $consultation = $teacher->taughtConsultations()
        // semua konsultasi yang ditangani guru yang sedang login.
            ->with([
                'student',
                'rating',
                'materials',
                'messages' => function ($query) {
                    $query->with('user')->orderBy('created_at');
                },
            ])
            ->findOrFail($id);

        return view('guru.consultations.show', [
            'consultation' => $consultation,
        ]);
        // variabel yang menampung query relasi messages

    }

    public function storeMaterial(Request $request, $id): RedirectResponse
    {
        $teacher = $request->user();
        if ($teacher->role !== 'guru') {
            abort(403);
        }

        $consultation = $teacher->taughtConsultations()->findOrFail($id);

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:150'],
            'description' => ['nullable', 'string', 'max:2000'],
            'file' => ['required', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:5120'],
        ]);

        // Simpan file ke storage/app/public/consultation-materials.
        $path = $request->file('file')->store('consultation-materials', 'public');

        // Simpan data materi ke database.
        DB::transaction(function () use ($consultation, $teacher, $validated, $path) {
            // memastikan proses database berjalan dengan aman. Kalau proses di dalamnya gagal, perubahan database akan dibatalkan secara otomatis.
            $consultation->materials()->create([
                'teacher_id' => $teacher->id,
                'title' => $validated['title'],
                'description' => $validated['description'] ?? null,
                'file_path' => $path,
            ]);
        });

        return back()->with('status', 'Materi konsultasi berhasil diunggah.');
    }

    public function destroyMaterial(Request $request, $id, $materialId): RedirectResponse
    {
        $teacher = $request->user();
        if ($teacher->role !== 'guru') {
            abort(403);
        }

        $consultation = $teacher->taughtConsultations()->findOrFail($id);
        $material = $consultation->materials()->findOrFail($materialId);

        $filePath = $material->file_path;

        // Hapus data di database dulu.
        DB::transaction(function () use ($material) {
            $material->delete();
        });

        // Kalau database sudah berhasil dihapus, hapus file-nya.
        Storage::disk('public')->delete($filePath);

        return back()->with('status', 'Materi konsultasi berhasil dihapus.');
    }

    public function update(Request $request, $id): RedirectResponse
    {
        $guru = $request->user();

        if ($guru->role !== 'guru') {
            abort(403);
        }

        // Cek isi form sebelum disimpan.
        $request->validate([
            'status' => 'required|in:menunggu,diproses,selesai',
            'catatan' => 'nullable|string|max:5000',
            // validasi materi
            'title' => 'nullable|required_with:file|string|max:150',
            'description' => 'nullable|string|max:2000',
            'file' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:5120',
        ]);

        $konsultasi = $guru->taughtConsultations()->findOrFail($id);

        // Simpan jawaban dan status.
        DB::transaction(function () use ($konsultasi, $request) {
            $konsultasi->update([
                'catatan' => $request->catatan,
                'status' => $request->status,
            ]);
        });

        // Kalau guru ikut upload materi, simpan materinya juga.
        if ($request->hasFile('file')) {
            $file = $request->file('file');
            $lokasiFile = $file->store('consultation-materials', 'public');

            DB::transaction(function () use ($konsultasi, $guru, $request, $lokasiFile) {
                $konsultasi->materials()->create([
                    'teacher_id' => $guru->id,
                    'title' => $request->title,
                    'description' => $request->description,
                    'file_path' => $lokasiFile,

                ]);
            });
            // erfungsi untuk menyimpan data materi konsultasi ke databas
        }

        return back()->with('status', 'Perubahan berhasil disimpan.');
    }

    // Kirim pesan chat konsultasi.
    public function storeMessage(Request $request, $id): RedirectResponse
    {
        $teacher = $request->user();

        if ($teacher->role !== 'guru') {
            abort(403);
        }

        $consultation = $teacher->taughtConsultations()->findOrFail($id);

        $validated = $request->validate([
            'message' => ['required', 'string', 'max:2000'],
        ]);

        $consultation->messages()->create([
            'user_id' => $teacher->id,
            'message' => $validated['message'],
        ]);

        return back()->with('status', 'Pesan berhasil dikirim.');
    }
}
