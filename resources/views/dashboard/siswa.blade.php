@extends('layouts.app')

@section('title', 'Dashboard Siswa')
@section('body-class', 'admin-dashboard student-dashboard')
@section('brand-href', route('siswa.dashboard'))
@section('nav-label', 'Navigasi siswa')

@section('sidebar-nav')
    @include('layouts.partials.sidebar-siswa', ['active' => 'dashboard'])
@endsection

@section('user-role-label', 'Siswa')

@section('content')
    @php
        $user = auth()->user();
        $firstName = \Illuminate\Support\Str::of($user->name)->trim()->before(' ');
        $activeCount = $waitingCount + $processingCount;
    @endphp

    <header class="topbar">
        <div>
            <h1>Halo, {{ $firstName }}.</h1>
            <p class="topbar-subtitle">Pantau konsultasi belajarmu, lihat progresnya, dan lanjutkan diskusi dengan guru.</p>
        </div>
        <div class="admin-profile">
            <span class="profile-avatar" aria-hidden="true">{{ strtoupper(substr($user->name, 0, 1)) }}</span>
            <span class="profile-name">{{ $user->name }}</span>
        </div>
    </header>

    @if (session('status'))
        <div class="student-form-success" role="status">{{ session('status') }}</div>
    @endif

    <section class="dashboard-hero" aria-label="Aksi cepat siswa">
        <div>
            <h2>Butuh bantuan belajar?</h2>
            <p>Buat konsultasi baru, pilih guru yang sesuai, dan ikuti perkembangannya di sini.</p>
        </div>
        <div style="display:flex;gap:12px;flex-wrap:wrap;">
            <a class="hero-cta" href="{{ route('siswa.consultations.create') }}">Buat Konsultasi</a>
            <a class="btn-action-secondary" href="{{ route('siswa.consultations.index') }}">Lihat Riwayat</a>
        </div>
    </section>

    <section class="dashboard-stats" aria-label="Ringkasan konsultasi">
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
                <p>5 pengajuan terakhir Anda.</p>
            </div>
            <a class="section-link" href="{{ route('siswa.consultations.index') }}">Lihat semua riwayat</a>
        </div>

        <div class="table-scroll">
            <table>
                <thead>
                    <tr>
                        <th>Mata Pelajaran</th>
                        <th>Topik</th>
                        <th>Jenis</th>
                        <th>Guru</th>
                        <th>Tanggal</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($consultations as $consultation)
                        <tr>
                            <td>{{ $consultation->subject }}</td>
                            <td>{{ $consultation->topic }}</td>
                            <td>{{ $consultation->tipe === 'materi' ? 'Materi' : 'Ketemu' }}</td>
                            <td>{{ $consultation->teacher ? $consultation->teacher->name : 'Belum dipilih' }}</td>
                            <td>{{ $consultation->tanggal ? $consultation->tanggal->format('d M Y') : $consultation->created_at->format('d M Y') }}</td>
                            <td><span class="student-status-badge status-{{ $consultation->status }}">{{ ucfirst($consultation->status) }}</span></td>
                            <td>
                                <a href="{{ route('siswa.consultations.show', $consultation->id) }}" class="btn-action btn-action-secondary">Detail</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td class="student-empty-state" colspan="7">Belum ada konsultasi. Mulai dengan membuat konsultasi pertama.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
@endsection
