<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class StudentConsultationController extends Controller
{
    public function index(Request $request): View
    {
        $student = $request->user();

        if ($student->role !== 'siswa') {
            abort(403);
        }

        // Hitung jumlah konsultasi untuk setiap status.
        $totalConsultations = $student->consultations()->count();
        $waitingCount = $student->consultations()->where('status', 'menunggu')->count();
        $processingCount = $student->consultations()->where('status', 'diproses')->count();
        $completedCount = $student->consultations()->where('status', 'selesai')->count();

        $consultations = $student->consultations()
            ->with('teacher')
            ->latest()
            ->limit(5)
            ->get();

        return view('dashboard.siswa', [
            'totalConsultations' => $totalConsultations,
            'waitingCount' => $waitingCount,
            'processingCount' => $processingCount,
            'completedCount' => $completedCount,
            'consultations' => $consultations,
        ]);
    }

    public function create(Request $request): View
    {
        $student = $request->user();

        if ($student->role !== 'siswa') {
            abort(403);
        }

        $teachers = User::where('role', 'guru')
            ->with(['schedules' => function ($query) {
                $query->where('is_active', true)
                    ->orderByRaw("FIELD(day, 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu')")
                    ->orderBy('start_time');
            }])
            ->orderBy('name')
            ->get(['id', 'name', 'subject']);

        $subjects = $teachers->pluck('subject')
            ->filter()
            ->unique()
            ->sort()
            ->values();

        return view('siswa.consultations.create', [
            'teachers' => $teachers,
            'subjects' => $subjects,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $student = $request->user();

        if ($student->role !== 'siswa') {
            abort(403);
        }

        $validated = $request->validate([
            // Guru yang dipilih harus punya role guru.
            'teacher_id' => [
                'nullable',
                'integer',
                Rule::exists('users', 'id')->where('role', 'guru'),
            ],
            'tanggal' => ['nullable', 'date', 'required_if:tipe,ketemu'],
            'tipe' => ['required', 'in:materi,ketemu'],
            'waktu' => ['nullable', 'date_format:H:i', 'required_if:tipe,ketemu'],
            'tempat' => ['nullable', 'string', 'max:150', 'required_if:tipe,ketemu'],
            'subject' => ['nullable', 'string', 'max:100', 'required_without:teacher_id'],
            'topic' => ['required', 'string', 'max:150'],
            'description' => ['required', 'string', 'max:5000'],
        ]);

        if ($validated['tipe'] !== 'ketemu') {
            $validated['waktu'] = null;
            $validated['tempat'] = null;
        }

        if (! empty($validated['teacher_id'])) {
            $teacher = User::query()
                ->where('role', 'guru')
                ->findOrFail($validated['teacher_id']);

            $validated['subject'] = $teacher->subject ?: ($validated['subject'] ?? '');
        }

        if (blank($validated['subject'] ?? null)) {
            return back()
                ->withInput()
                ->withErrors(['subject' => 'Mata pelajaran wajib diisi.']);
        }

        $student->consultations()->create($validated);

        return redirect()
            ->route('siswa.dashboard')
            ->with('status', 'Konsultasi berhasil dikirim.');
    }

    public function riwayat(Request $request): View
    // buat ngirim konsultasi
    {
        $student = $request->user();

        if ($student->role !== 'siswa') {
            abort(403);
        }

        $query = $student->consultations()->with('teacher');

        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }

        if ($request->filled('search')) {
            $search = $request->input('search');
            // Cari berdasarkan topik, mapel, atau nama guru.
            $query->where(function ($q) use ($search) {
                $q->where('topic', 'like', "%{$search}%")
                    ->orWhere('subject', 'like', "%{$search}%")
                    ->orWhereHas('teacher', function ($sub) use ($search) {
                        $sub->where('name', 'like', "%{$search}%");
                    });
            });
        }
        // menampilkan daftar riwayat konsultasi milik siswa yang sedang login

        $consultations = $query->latest()->get();

        return view('siswa.consultations.index', [
            'consultations' => $consultations,
            'currentStatus' => $request->input('status'),
            'currentSearch' => $request->input('search'),
        ]);
    }

    public function show(Request $request, $id): View
    // melihat konsultasi sendiri.
    {
        $student = $request->user();

        if ($student->role !== 'siswa') {
            abort(403);
        }

        $consultation = $student->consultations()
            ->with([
                'teacher',
                'rating',
                'materials',
                'messages' => function ($query) {
                    $query->with('user')->orderBy('created_at');
                },
            ])
            ->findOrFail($id);

        return view('siswa.consultations.show', [
            'consultation' => $consultation,
        ]);
    }

    public function rating(Request $request, $id): RedirectResponse
    {
        $student = $request->user();

        if ($student->role !== 'siswa') {
            abort(403);
        }

        $consultation = $student->consultations()->findOrFail($id);

        if ($consultation->status !== 'selesai') {
            return back()->withErrors(['rating' => 'Rating hanya bisa diberikan setelah konsultasi selesai.']);
        }

        if ($consultation->rating()->exists()) {
            return back()->withErrors(['rating' => 'Konsultasi ini sudah kamu beri rating.']);
        }

        $validated = $request->validate([
            'rating' => ['required', 'integer', 'between:1,5'],
            'review' => ['nullable', 'string', 'max:1000'],
        ]);

        // Simpan rating ke database.
        DB::transaction(function () use ($consultation, $student, $validated) {
            // menyimpan rating dan ulasan siswa terhadap konsultasi ke database.
            $consultation->rating()->create([
                'student_id' => $student->id,
                'rating' => $validated['rating'],
                'review' => $validated['review'] ?? null,
            ]);
        });

        return back()->with('status', 'Terima kasih, rating kamu berhasil disimpan.');
    }

    // Kirim pesan chat konsultasi.
    public function storeMessage(Request $request, $id): RedirectResponse
    {
        $student = $request->user();

        if ($student->role !== 'siswa') {
            abort(403);
        }

        $consultation = $student->consultations()->findOrFail($id);

        $validated = $request->validate([
            'message' => ['required', 'string', 'max:2000'],
        ]);

        $consultation->messages()->create([
            'user_id' => $student->id,
            'message' => $validated['message'],
        ]);

        return back()->with('status', 'Pesan berhasil dikirim.');
    }

    public function destroy(Request $request, $id): RedirectResponse
    {
        $student = $request->user();

        if ($student->role !== 'siswa') {
            abort(403);
        }

        $consultation = $student->consultations()->findOrFail($id);
        $consultation->delete();

        return redirect()
            ->route('siswa.consultations.index')
            ->with('status', 'Riwayat konsultasi berhasil dihapus.');
    }
}
