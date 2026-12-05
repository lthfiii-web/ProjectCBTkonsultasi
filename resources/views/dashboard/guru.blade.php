@extends('layouts.app')

@section('title', 'Dashboard Guru')
@section('body-class', 'admin-dashboard student-dashboard')
@section('brand-href', route('guru.dashboard'))
@section('nav-label', 'Navigasi guru')

@section('sidebar-nav')
    @include('layouts.partials.sidebar-guru', ['active' => 'dashboard'])
@endsection

@section('user-role-label', 'Guru' . (auth()->user()->subject ? ' · ' . auth()->user()->subject : ''))

@section('content')
    @php
        $user = auth()->user();
        $firstName = \Illuminate\Support\Str::of($user->name)->trim()->before(' ');
        $activeCount = $waitingCount + $processingCount;
    @endphp

    <header class="topbar">
        <div>
            <h1>Halo, {{ $firstName }}.</h1>
            <p class="topbar-subtitle">Pantau konsultasi yang masuk, tangani permintaan siswa, dan kelola jadwal Anda.</p>
        </div>
        <div class="admin-profile">
            <span class="profile-avatar" aria-hidden="true">{{ strtoupper(substr($user->name, 0, 1)) }}</span>
            <span class="profile-name">{{ $user->name }}</span>
        </div>
    </header>

    @if (session('status'))
        <div class="student-form-success" role="status">{{ session('status') }}</div>
    @endif

    <section class="dashboard-hero" aria-label="Aksi cepat guru">
        <div>
            <h2>{{ $activeCount }} konsultasi perlu perhatian</h2>
            <p>Lihat permintaan terbaru, respon siswa, dan pastikan jadwal konsultasi tetap teratur.</p>
        </div>
        <div style="display:flex;gap:12px;flex-wrap:wrap;">
            <a class="hero-cta" href="{{ route('guru.consultations.index') }}">Lihat Semua Konsultasi</a>
            <a class="btn-action-secondary" href="{{ route('guru.schedules.index') }}">Kelola Jadwal</a>
        </div>
    </section>

    <section class="dashboard-stats" aria-label="Ringkasan konsultasi guru">
        <article class="dashboard-stat-card stat-total">
            <div class="stat-card-head">
                <p class="stat-label">Total</p>
                <span class="stat-icon" aria-hidden="true"><x-icon name="list" /></span>
            </div>
            <p class="stat-value">{{ number_format($totalConsultations) }}</p>
        </article>
        <article class="dashboard-stat-card stat-waiting">
            <div class="stat-card-head">
                <p class="stat-label">Menunggu</p>
                <span class="stat-icon" aria-hidden="true"><x-icon name="clock" /></span>
            </div>
            <p class="stat-value">{{ number_format($waitingCount) }}</p>
        </article>
        <article class="dashboard-stat-card stat-process">
            <div class="stat-card-head">
                <p class="stat-label">Diproses</p>
                <span class="stat-icon" aria-hidden="true"><x-icon name="refresh" /></span>
            </div>
            <p class="stat-value">{{ number_format($processingCount) }}</p>
        </article>
        <article class="dashboard-stat-card stat-done">
            <div class="stat-card-head">
                <p class="stat-label">Selesai</p>
                <span class="stat-icon" aria-hidden="true"><x-icon name="check" /></span>
            </div>
            <p class="stat-value">{{ number_format($completedCount) }}</p>
        </article>
    </section>

    <section class="users-section" aria-labelledby="recent-consultations-title">
        <div class="section-heading">
            <div>
                <h2 id="recent-consultations-title">Konsultasi Terbaru</h2>
                <p>5 pengajuan konsultasi terbaru yang ditujukan kepada Anda.</p>
            </div>
            <a class="section-link" href="{{ route('guru.consultations.index') }}">Lihat semua</a>
        </div>

        <div class="table-scroll">
            <table>
                <thead>
                    <tr>
                        <th>Nama Siswa</th>
                        <th>Kelas</th>
                        <th>Mata Pelajaran</th>
                        <th>Topik</th>
                        <th>Jenis</th>
                        <th>Tanggal</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($consultations as $consultation)
                        <tr>
                            <td><strong>{{ $consultation->student->name }}</strong></td>
                            <td>{{ $consultation->student->kelas ?? '-' }}</td>
                            <td>{{ $consultation->subject }}</td>
                            <td>{{ $consultation->topic }}</td>
                            <td>{{ $consultation->tipe === 'materi' ? 'Materi' : 'Ketemu' }}</td>
                            <td>{{ $consultation->tanggal ? $consultation->tanggal->format('d M Y') : $consultation->created_at->format('d M Y') }}</td>
                            <td>
                                <span class="student-status-badge status-{{ $consultation->status }}">
                                    {{ ucfirst($consultation->status) }}
                                </span>
                            </td>
                            <td>
                                <a href="{{ route('guru.consultations.show', $consultation->id) }}" class="btn-action btn-action-primary">
                                    Detail &amp; Respon
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td class="student-empty-state" colspan="8">Belum ada konsultasi masuk.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
@endsection
