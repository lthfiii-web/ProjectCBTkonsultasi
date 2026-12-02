<?php

namespace App\Http\Controllers;

use App\Models\Consultation;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Barryvdh\DomPDF\Facade\Pdf;
class AdminController extends Controller
{
    public function index(Request $request): View
    {
        if ($request->user()->role !== 'admin') {
            abort(403);
        }

        return view('dashboard.admin', [
            'totalUsers' => User::count(),
            'studentCount' => User::where('role', 'siswa')->count(),
            'teacherCount' => User::where('role', 'guru')->count(),
            'adminCount' => User::where('role', 'admin')->count(),
            'totalConsultations' => Consultation::count(),
            'latestUsers' => User::latest()->take(6)->get(),
        ]);
    }

    public function users(Request $request): View
    {
        if ($request->user()->role !== 'admin') {
            abort(403);
        }

        $query = User::query();

        if ($request->filled('role')) {
            $query->where('role', $request->input('role'));
        }

        if ($request->filled('search')) {
            $search = $request->input('search');
            // Cari nama atau email yang cocok.
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            });
        }

        $users = $query->latest()->get();

        return view('admin.users.index', [
            'users' => $users,
            'currentRole' => $request->input('role'),
            'currentSearch' => $request->input('search'),
        ]);
    }

    public function destroyUser(Request $request, $id): RedirectResponse
    {
        if ($request->user()->role !== 'admin') {
            abort(403);
        }

        if ((int) $request->user()->id === (int) $id) {
            return back()->withErrors(['error' => 'Anda tidak dapat menghapus akun Anda sendiri.']);
        }

        $user = User::findOrFail($id);
        $user->delete();

        return back()->with('status', 'Akun pengguna berhasil dihapus.');
    }

    public function consultations(Request $request): View
    {
        if ($request->user()->role !== 'admin') {
            abort(403);
        }

        $query = Consultation::with(['student', 'teacher']);

        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }

        if ($request->filled('search')) {
            $search = $request->input('search');
            // Cari berdasarkan topik, mapel, siswa, atau guru.
            $query->where(function ($q) use ($search) {
                $q->where('topic', 'like', "%{$search}%")
                    ->orWhere('subject', 'like', "%{$search}%")
                    ->orWhereHas('student', function ($sub) use ($search) {
                        $sub->where('name', 'like', "%{$search}%");
                    })
                    ->orWhereHas('teacher', function ($sub) use ($search) {
                        $sub->where('name', 'like', "%{$search}%");
                    });
            });
        }

        $consultations = $query->latest()->get();

        return view('admin.consultations.index', [
            'consultations' => $consultations,
            'currentStatus' => $request->input('status'),
            'currentSearch' => $request->input('search'),
        ]);
    }

    public function destroyConsultation(Request $request, $id): RedirectResponse
    {
        if ($request->user()->role !== 'admin') {
            abort(403);
        }

        $consultation = Consultation::findOrFail($id);
        $consultation->delete();

        return back()->with('status', 'Data konsultasi berhasil dihapus.');
    }
    
public function exportPdf(Request $request)
{
    if ($request->user()->role !== 'admin') {
        abort(403);
    }

    $consultations = Consultation::with(['student', 'teacher'])
        ->latest()
        ->get();

    $pdf = Pdf::loadView('admin.consultations.pdf', [
        'consultations' => $consultations,
    ])->setPaper('a4', 'landscape');

    return $pdf->download('laporan-konsultasi.pdf');
}
}
