@extends('layouts.app')

@section('title', 'Jadwal Aktif Guru')
@section('body-class', 'admin-dashboard student-dashboard')
@section('brand-href', route('guru.dashboard'))
@section('nav-label', 'Navigasi guru')

@section('sidebar-nav')
    @include('layouts.partials.sidebar-guru', ['active' => 'schedules'])
@endsection

@section('user-role-label', 'Guru' . (auth()->user()->subject ? ' · ' . auth()->user()->subject : ''))

@section('content')
    <header class="topbar">
        <div>
            <h1>Jadwal aktif</h1>
            <p class="topbar-subtitle">Atur hari dan jam kamu bisa menerima konsultasi.</p>
        </div>
        <div class="admin-profile">
            <span class="profile-avatar">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</span>
            <span class="profile-name">{{ auth()->user()->name }}</span>
        </div>
    </header>

    @if (session('status'))
        <div class="student-status-message" role="status">{{ session('status') }}</div>
    @endif

    @if ($errors->any())
        <div class="student-form-error" role="alert">
            @foreach ($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <div class="detail-grid">
        <div class="detail-panel">
            <h3>Tambah Jadwal</h3>
            <p class="form-hint">Pilih hari dan jam aktif kamu.</p>

            <form method="POST" action="{{ route('guru.schedules.store') }}">
                @csrf

                <div class="student-form-field student-form-field--spaced">
                    <label for="day">Hari</label>
                    <select id="day" name="day" class="filter-select form-select-full" required>
                        <option value="">Pilih hari</option>
                        @foreach ($days as $day)
                            <option value="{{ $day }}" @selected(old('day') === $day)>{{ $day }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="student-form-field student-form-field--spaced">
                    <label for="start_time">Jam Mulai</label>
                    <input type="time" id="start_time" name="start_time" value="{{ old('start_time') }}" required>
                </div>

                <div class="student-form-field student-form-field--spaced">
                    <label for="end_time">Jam Selesai</label>
                    <input type="time" id="end_time" name="end_time" value="{{ old('end_time') }}" required>
                </div>

                <div class="student-form-actions student-form-actions--start">
                    <button type="submit">Simpan Jadwal</button>
                </div>
            </form>
        </div>

        <div class="detail-panel">
            <h3>Daftar Jadwal</h3>

            @if ($schedules->isEmpty())
                <div class="note-box note-box--empty">
                    Belum ada jadwal. Tambahkan jadwal aktif kamu.
                </div>
            @else
                <div class="table-scroll">
                    <table>
                        <thead>
                            <tr>
                                <th>Hari</th>
                                <th>Jam</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($schedules as $schedule)
                                <tr>
                                    <td><strong>{{ $schedule->day }}</strong></td>
                                    <td>{{ \Carbon\Carbon::parse($schedule->start_time)->format('H:i') }} - {{ \Carbon\Carbon::parse($schedule->end_time)->format('H:i') }}</td>
                                    <td>
                                        @if ($schedule->is_active)
                                            <span class="student-status-badge status-selesai">Aktif</span>
                                        @else
                                            <span class="student-status-badge status-menunggu">Tidak Aktif</span>
                                        @endif
                                    </td>
                                    <td>
                                        <div class="material-actions">
                                            <form method="POST" action="{{ route('guru.schedules.toggle', $schedule->id) }}" class="form-inline">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit" class="btn-action">
                                                    {{ $schedule->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                                                </button>
                                            </form>

                                            <form method="POST" action="{{ route('guru.schedules.destroy', $schedule->id) }}" class="form-inline" onsubmit="return confirm('Hapus jadwal ini?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn-action btn-danger">Hapus</button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>
@endsection
