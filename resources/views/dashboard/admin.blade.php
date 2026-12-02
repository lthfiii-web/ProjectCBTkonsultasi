@extends('layouts.app')

@section('title', 'Dashboard Admin')
@section('body-class', 'admin-dashboard')
@section('brand-href', route('admin.dashboard'))
@section('nav-label', 'Navigasi admin')

@section('sidebar-nav')
    @include('layouts.partials.sidebar-admin', ['active' => 'dashboard'])
@endsection

@section('user-role-label', 'Administrator')

@section('content')
    @php
        $user = auth()->user();
    @endphp

    <header class="dashboard-hero" aria-labelledby="dashboard-title">
        <div class="dashboard-hero-main">
            <p class="dashboard-kicker">Dashboard Admin</p>
            <h1 id="dashboard-title">Ringkasan Sekolah</h1>
            <p class="dashboard-hero-text">
                Pantau akun pengguna dan aktivitas konsultasi dalam satu tempat. Data di bawah ini diperbarui dari catatan sistem.
            </p>
            <div class="dashboard-hero-actions">
                <a class="student-create-button" href="{{ route('admin.users.index') }}">
                    <span class="button-icon" aria-hidden="true"><x-icon name="users" /></span>
                    Kelola Pengguna
                </a>
                <a class="dashboard-secondary-action" href="{{ route('admin.consultations.index') }}">Lihat konsultasi</a>
            </div>
        </div>
        <div class="dashboard-hero-panel">
            <div class="hero-profile">
                <span class="profile-avatar hero-avatar">{{ strtoupper(substr($user->name, 0, 1)) }}</span>
                <div>
                    <p class="hero-profile-name">{{ $user->name }}</p>
                    <p class="hero-profile-meta">Administrator · {{ now()->translatedFormat('d M Y') }}</p>
                </div>
            </div>
            <dl class="hero-snapshot">
                <div class="hero-snapshot-item">
                    <dt>Total akun</dt>
                    <dd>{{ number_format($totalUsers) }}</dd>
                </div>
                <div class="hero-snapshot-item">
                    <dt>Konsultasi</dt>
                    <dd>{{ number_format($totalConsultations) }}</dd>
                </div>
            </dl>
        </div>
    </header>

    <section class="dashboard-stats" aria-label="Ringkasan data">
        <article class="dashboard-stat-card is-total">
            <div class="dashboard-stat-head">
                <p class="summary-stat-label">Total akun</p>
                <span class="stat-icon" aria-hidden="true"><x-icon name="users" /></span>
            </div>
            <p class="summary-stat-value">{{ number_format($totalUsers) }}</p>
            <p class="dashboard-stat-note">Seluruh akun yang terdaftar di sistem.</p>
        </article>
        <article class="dashboard-stat-card is-processing">
            <div class="dashboard-stat-head">
                <p class="summary-stat-label">Siswa</p>
                <span class="stat-icon" aria-hidden="true"><x-icon name="graduation" /></span>
            </div>
            <p class="summary-stat-value">{{ number_format($studentCount) }}</p>
            <p class="dashboard-stat-note">Akun siswa yang dapat mengajukan konsultasi.</p>
        </article>
        <article class="dashboard-stat-card is-waiting">
            <div class="dashboard-stat-head">
                <p class="summary-stat-label">Guru</p>
                <span class="stat-icon" aria-hidden="true"><x-icon name="book" /></span>
            </div>
            <p class="summary-stat-value">{{ number_format($teacherCount) }}</p>
            <p class="dashboard-stat-note">Guru yang menangani konsultasi siswa.</p>
        </article>
        <article class="dashboard-stat-card is-done">
            <div class="dashboard-stat-head">
                <p class="summary-stat-label">Konsultasi</p>
                <span class="stat-icon" aria-hidden="true"><x-icon name="list" /></span>
            </div>
            <p class="summary-stat-value">{{ number_format($totalConsultations) }}</p>
            <p class="dashboard-stat-note">Total permintaan konsultasi yang tercatat.</p>
        </article>
    </section>

    <section class="users-section dashboard-recent">
        <div class="section-heading">
            <div>
                <p class="dashboard-section-kicker">Pengguna terbaru</p>
                <h2>Pendaftaran Terbaru</h2>
                <p class="section-subtitle">Akun yang baru dibuat dalam sistem.</p>
            </div>
            <a class="btn-action" href="{{ route('admin.users.index') }}">Lihat semua</a>
        </div>

        <div class="table-scroll">
            <table>
                <thead>
                    <tr>
                        <th>Nama</th>
                        <th>Email</th>
                        <th>Peran</th>
                        <th>Bergabung</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($latestUsers as $latestUser)
                        <tr>
                            <td>
                                <div class="table-user">
                                    <span class="table-avatar">{{ strtoupper(substr($latestUser->name, 0, 1)) }}</span>
                                    <span>{{ $latestUser->name }}</span>
                                </div>
                            </td>
                            <td>{{ $latestUser->email }}</td>
                            <td><span class="role-badge role-{{ $latestUser->role }}">{{ ucfirst($latestUser->role) }}</span></td>
                            <td>{{ $latestUser->created_at ? $latestUser->created_at->format('d M Y') : '-' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td class="empty-state" colspan="4">Belum ada akun terdaftar.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
@endsection
