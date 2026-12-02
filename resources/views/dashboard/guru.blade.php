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

    <header class="dashboard-hero" aria-labelledby="dashboard-title">
        <div class="dashboard-hero-main">
            <p class="dashboard-kicker">Dashboard Guru</p>
            <h1 id="dashboard-title">Halo, {{ $firstName }}.</h1>
            <p class="dashboard-hero-text">
                Lihat konsultasi yang masuk, pantau progres siswa, dan respon permintaan yang membutuhkan perhatianmu.
            </p>
            <div class="dashboard-hero-actions">
                <a class="student-create-button" href="{{ route('guru.consultations.index') }}">
                    <span class="button-icon" aria-hidden="true"><x-icon name="list" /></span>
                    Lihat Semua Konsultasi
                </a>
                <a class="dashboard-secondary-action" href="{{ route('guru.schedules.index') }}">Kelola jadwal</a>
            </div>
        </div>
        <div class="dashboard-hero-panel">
            <div class="hero-profile">
                <span class="profile-avatar hero-avatar">{{ strtoupper(substr($user->name, 0, 1)) }}</span>
                <div>
                    <p class="hero-profile-name">{{ $user->name }}</p>
                    <p class="hero-profile-meta">{{ $user->subject ? 'Guru '.$user->subject : 'Guru' }}</p>
                </div>
            </div>
            <dl class="hero-snapshot">
                <div class="hero-snapshot-item">
                    <dt>Perlu tindakan</dt>
                    <dd>{{ number_format($activeCount) }}</dd>
                </div>
                <div class="hero-snapshot-item">
                    <dt>Selesai</dt>
                    <dd>{{ number_format($completedCount) }}</dd>
                </div>
            </dl>
        </div>
    </header>

    @if (session('status'))
        <div class="student-status-message" role="status">{{ session('status') }}</div>
    @endif

    <section class="dashboard-stats" aria-label="Ringkasan konsultasi guru">
        <article class="dashboard-stat-card is-total">
            <div class="dashboard-stat-head">
                <p class="summary-stat-label">Total konsultasi</p>
                <span class="stat-icon" aria-hidden="true"><x-icon name="list" /></span>
            </div>
            <p class="summary-stat-value">{{ number_format($totalConsultations) }}</p>
            <p class="dashboard-stat-note">Semua konsultasi yang ditujukan kepada Anda.</p>
        </article>
        <article class="dashboard-stat-card is-waiting">
            <div class="dashboard-stat-head">
                <p class="summary-stat-label">Menunggu</p>
                <span class="stat-icon" aria-hidden="true"><x-icon name="clock" /></span>
            </div>
            <p class="summary-stat-value">{{ number_format($waitingCount) }}</p>
            <p class="dashboard-stat-note">Permintaan baru yang belum diproses.</p>
        </article>
        <article class="dashboard-stat-card is-processing">
            <div class="dashboard-stat-head">
                <p class="summary-stat-label">Diproses</p>
                <span class="stat-icon" aria-hidden="true"><x-icon name="refresh" /></span>
            </div>
            <p class="summary-stat-value">{{ number_format($processingCount) }}</p>
            <p class="dashboard-stat-note">Konsultasi yang sedang Anda tangani.</p>
        </article>
        <article class="dashboard-stat-card is-done">
            <div class="dashboard-stat-head">
                <p class="summary-stat-label">Selesai</p>
                <span class="stat-icon" aria-hidden="true"><x-icon name="check" /></span>
            </div>
            <p class="summary-stat-value">{{ number_format($completedCount) }}</p>
            <p class="dashboard-stat-note">Konsultasi yang sudah dituntaskan.</p>
        </article>
    </section>

    <section class="users-section student-consultations dashboard-recent" aria-labelledby="recent-consultations-title">
        <div class="section-heading">
            <div>
                <p class="dashboard-section-kicker">Aktivitas terbaru</p>
                <h2 id="recent-consultations-title">Konsultasi Terbaru</h2>
                <p class="student-section-subtitle">5 pengajuan konsultasi terbaru yang ditujukan kepada Anda.</p>
            </div>
            <a class="btn-action" href="{{ route('guru.consultations.index') }}">Lihat semua</a>
        </div>

        <div class="table-scroll">
            <table>
                <thead>
                    <tr>
                        <th>Nama Siswa</th>
                        <th>Kelas</th>
                        <th>Mata Pelajaran</th>
                        <th>Topik</th>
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
                            <td class="student-empty-state" colspan="7">
                                <span class="student-empty-icon"><x-icon name="inbox" /></span>
                                <strong>Belum ada konsultasi.</strong>
                                <span>Permintaan konsultasi dari siswa akan muncul di sini.</span>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
@endsection
