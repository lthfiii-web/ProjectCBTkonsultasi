@extends('layouts.app')

@section('title', 'Buat Konsultasi')
@section('body-class', 'admin-dashboard student-dashboard')
@section('brand-href', route('siswa.dashboard'))
@section('nav-label', 'Navigasi siswa')

@section('sidebar-nav')
    @include('layouts.partials.sidebar-siswa', ['active' => 'create'])
@endsection

@section('user-role-label', 'Siswa')

@section('content')
    <header class="topbar">
        <div>
            <h1>Buat konsultasi</h1>
            <p class="topbar-subtitle">Isi detail materi yang ingin kamu tanyakan ke guru.</p>
        </div>
        <div class="admin-profile">
            <span class="profile-avatar">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</span>
            <span class="profile-name">{{ auth()->user()->name }}</span>
        </div>
    </header>

    <section class="users-section student-form-panel">
        <h2>Form Pengajuan</h2>
        <p>Ceritakan materi yang ingin kamu konsultasikan.</p>

        @if ($errors->any())
            <div class="student-form-error" role="alert">
                Periksa kembali isian yang ditandai.
            </div>
        @endif

        <form method="POST" action="{{ route('siswa.consultations.store') }}">
            @csrf

            <div class="student-form-grid">
                <div class="student-form-field">
                    <label for="teacher_id">Guru (opsional)</label>

                    <select id="teacher_id" name="teacher_id">
                        <option value="">Belum memilih guru</option>
                        @foreach ($teachers as $teacher)
                            <option value="{{ $teacher->id }}" @selected((string) old('teacher_id') === (string) $teacher->id)>
                                {{ $teacher->name }}{{ $teacher->subject ? ' - '.$teacher->subject : '' }}
                            </option>
                        @endforeach
                    </select>
                    @error('teacher_id')
                        <span class="student-field-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="student-form-field">
                    <label for="subject">Mata Pelajaran</label>
                    <input id="subject" name="subject" value="{{ old('subject') }}" maxlength="100" placeholder="Contoh: Matematika" required>
                    @error('subject')
                        <span class="student-field-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="student-form-field student-form-field-full">
                    <label for="tanggal">Tanggal Konsultasi (opsional)</label>
                    <input type="date" id="tanggal" name="tanggal" value="{{ old('tanggal') }}" min="{{ date('Y-m-d') }}">
                    @error('tanggal')
                        <span class="student-field-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="student-form-field student-form-field-full">
                    <label for="topic">Topik</label>
                    <input id="topic" name="topic" value="{{ old('topic') }}" maxlength="150" required>
                    @error('topic')
                        <span class="student-field-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="student-form-field student-form-field-full">
                    <label for="description">Pertanyaan / Detail</label>
                    <textarea id="description" name="description" maxlength="5000" required>{{ old('description') }}</textarea>
                    @error('description')
                        <span class="student-field-error">{{ $message }}</span>
                    @enderror
                </div>
            </div>

            <div class="student-form-actions">
                <a href="{{ route('siswa.dashboard') }}">Batal</a>
                <button type="submit">Kirim Konsultasi</button>
            </div>
        </form>
    </section>

    <section class="users-section student-form-panel">
        <h2>Jadwal Aktif Guru</h2>
        <p>Lihat jadwal guru sebelum memilih waktu konsultasi.</p>

        <div class="table-scroll">
            <table>
                <thead>
                    <tr>
                        <th>Nama Guru</th>
                        <th>Mata Pelajaran</th>
                        <th>Jadwal Aktif</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($teachers as $teacher)
                        <tr>
                            <td><strong>{{ $teacher->name }}</strong></td>
                            <td>{{ $teacher->subject ?? '-' }}</td>
                            <td>
                                @if ($teacher->schedules->isEmpty())
                                    <span class="form-hint">Belum ada jadwal</span>
                                @else
                                    @foreach ($teacher->schedules as $schedule)
                                        <div>
                                            {{ $schedule->day }},
                                            {{ \Carbon\Carbon::parse($schedule->start_time)->format('H:i') }} -
                                            {{ \Carbon\Carbon::parse($schedule->end_time)->format('H:i') }}
                                        </div>
                                    @endforeach
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="student-empty-state">Belum ada data guru.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
@endsection
