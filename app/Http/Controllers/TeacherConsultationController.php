<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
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
    {
        $teacher = $request->user();
        if ($teacher->role !== 'guru') {
            abort(403);
        }

        $consultation = $teacher->taughtConsultations()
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

        $consultation->materials()->create([
            'teacher_id' => $teacher->id,
            'title' => $validated['title'],
            'description' => $validated['description'] ?? null,
            'file_path' => $path,
        ]);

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

        Storage::disk('public')->delete($material->file_path);
        $material->delete();

        return back()->with('status', 'Materi konsultasi berhasil dihapus.');
    }

    public function update(Request $request, $id): RedirectResponse
    {
        $teacher = $request->user();
        if ($teacher->role !== 'guru') {
            abort(403);
        }

        $consultation = $teacher->taughtConsultations()->findOrFail($id);

        $validated = $request->validate([
            'status' => ['required', 'in:menunggu,diproses,selesai'],
            'catatan' => ['nullable', 'string', 'max:5000'],
        ]);

        $consultation->update($validated);

        return back()->with('status', 'Perubahan konsultasi berhasil disimpan.');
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
