<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TeacherScheduleController extends Controller
{
    // Tampilkan halaman jadwal guru.
    public function index(Request $request): View
    {
        $teacher = $request->user();

        if ($teacher->role !== 'guru') {
            abort(403);
        }

        $schedules = $teacher->schedules()
            ->orderByRaw("FIELD(day, 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu')")
            ->orderBy('start_time')
            ->get();

        $days = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu'];

        return view('guru.schedules.index', [
            'schedules' => $schedules,
            'days' => $days,
        ]);
    }

    // Simpan jadwal baru.
    public function store(Request $request): RedirectResponse
    {
        $teacher = $request->user();

        if ($teacher->role !== 'guru') {
            abort(403);
        }

        $validated = $request->validate([
            'day' => ['required', 'in:Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu'],
            'start_time' => ['required', 'date_format:H:i'],
            'end_time' => ['required', 'date_format:H:i', 'after:start_time'],
        ]);

        $teacher->schedules()->create([
            'day' => $validated['day'],
            'start_time' => $validated['start_time'],
            'end_time' => $validated['end_time'],
            'is_active' => true,
        ]);

        return back()->with('status', 'Jadwal berhasil ditambahkan.');
    }

    // Ubah status aktif / tidak aktif.
    public function toggle(Request $request, $id): RedirectResponse
    {
        $teacher = $request->user();

        if ($teacher->role !== 'guru') {
            abort(403);
        }

        $schedule = $teacher->schedules()->findOrFail($id);
        $schedule->update([
            'is_active' => ! $schedule->is_active,
        ]);

        return back()->with('status', 'Status jadwal berhasil diubah.');
    }

    // Hapus jadwal.
    public function destroy(Request $request, $id): RedirectResponse
    {
        $teacher = $request->user();

        if ($teacher->role !== 'guru') {
            abort(403);
        }

        $schedule = $teacher->schedules()->findOrFail($id);
        $schedule->delete();

        return back()->with('status', 'Jadwal berhasil dihapus.');
    }
}
