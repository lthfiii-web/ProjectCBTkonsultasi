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

    <header class="topbar">
        <div>
            <h1>Dashboard Admin</h1>
            <p class="topbar-subtitle">Ringkasan pengguna dan aktivitas konsultasi di sekolah Anda.</p>
        </div>
        <div class="admin-profile">
            <span class="profile-avatar" aria-hidden="true">{{ strtoupper(substr($user->name, 0, 1)) }}</span>
            <span class="profile-name">{{ $user->name }}</span>
        </div>
    </header>

    <section class="dashboard-hero" aria-label="Aksi cepat admin">
        <div>
            <h2>Kelola sistem konsultasi</h2>
            <p>Pantau akun, periksa konsultasi, dan pastikan alur bimbingan berjalan lancar.</p>
        </div>
        <div style="display:flex;gap:12px;flex-wrap:wrap;">
            <a class="hero-cta" href="{{ route('admin.users.index') }}">Kelola Pengguna</a>
            <a class="btn-action-secondary" href="{{ route('admin.consultations.index') }}">Lihat Konsultasi</a>
        </div>
    </section>

    <section class="dashboard-stats" aria-label="Ringkasan data">
        <article class="dashboard-stat-card stat-total">
            <div class="stat-card-head">
                <p class="stat-label">Total Akun</p>
                <span class="stat-icon" aria-hidden="true"><x-icon name="users" /></span>
            </div>
            <p class="stat-value">{{ number_format($totalUsers) }}</p>
        </article>
        <article class="dashboard-stat-card stat-process">
            <div class="stat-card-head">
                <p class="stat-label">Siswa</p>
                <span class="stat-icon" aria-hidden="true"><x-icon name="graduation" /></span>
            </div>
            <p class="stat-value">{{ number_format($studentCount) }}</p>
        </article>
        <article class="dashboard-stat-card stat-waiting">
            <div class="stat-card-head">
                <p class="stat-label">Guru</p>
                <span class="stat-icon" aria-hidden="true"><x-icon name="book" /></span>
            </div>
            <p class="stat-value">{{ number_format($teacherCount) }}</p>
        </article>
        <article class="dashboard-stat-card stat-done">
            <div class="stat-card-head">
                <p class="stat-label">Konsultasi</p>
                <span class="stat-icon" aria-hidden="true"><x-icon name="list" /></span>
            </div>
            <p class="stat-value">{{ number_format($totalConsultations) }}</p>
        </article>
    </section>

    <section class="users-section" aria-labelledby="recent-users-title">
        <div class="section-heading">
            <div>
                <h2 id="recent-users-title">Pendaftaran Terbaru</h2>
                <p>Akun yang baru dibuat dalam sistem.</p>
            </div>
            <a class="section-link" href="{{ route('admin.users.index') }}">Lihat semua pengguna</a>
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
                            <td><strong>{{ $latestUser->name }}</strong></td>
                            <td>{{ $latestUser->email }}</td>
                            <td><span class="role-badge role-{{ $latestUser->role }}">{{ ucfirst($latestUser->role) }}</span></td>
                            <td>{{ $latestUser->created_at ? $latestUser->created_at->format('d M Y') : '-' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td class="student-empty-state" colspan="4">Belum ada akun terdaftar.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
@endsection
