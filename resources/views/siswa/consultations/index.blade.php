@extends('layouts.app')

@section('title', 'Riwayat Konsultasi')
@section('body-class', 'admin-dashboard student-dashboard')
@section('brand-href', route('siswa.dashboard'))
@section('nav-label', 'Navigasi siswa')

@section('sidebar-nav')
    @include('layouts.partials.sidebar-siswa', ['active' => 'consultations'])
@endsection

@section('user-role-label', 'Siswa')

@section('content')
    <header class="topbar">
        <div>
            <h1>Riwayat Konsultasi</h1>
            <p class="topbar-subtitle">Pantau semua pengajuan konsultasi yang pernah Anda buat.</p>
        </div>
        <div class="admin-profile">
            <span class="profile-avatar" aria-hidden="true">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</span>
            <span class="profile-name">{{ auth()->user()->name }}</span>
        </div>
    </header>

    @if (session('status'))
        <div class="student-form-success" role="status">{{ session('status') }}</div>
    @endif

    <section class="users-section">
        <div class="section-heading">
            <div>
                <h2>Semua Konsultasi</h2>
                <p>Daftar seluruh riwayat pengajuan konsultasi Anda.</p>
            </div>
            <a class="hero-cta" href="{{ route('siswa.consultations.create') }}">Buat Konsultasi</a>
        </div>

        <form method="GET" action="{{ route('siswa.consultations.index') }}" class="filter-bar">
            <input
                type="text"
                name="search"
                class="filter-search"
                placeholder="Cari topik atau mata pelajaran..."
                value="{{ $currentSearch }}"
            >
            <select name="status" class="filter-select">
                <option value="">Semua Status</option>
                <option value="menunggu" @selected($currentStatus === 'menunggu')>Menunggu</option>
                <option value="diproses" @selected($currentStatus === 'diproses')>Diproses</option>
                <option value="selesai" @selected($currentStatus === 'selesai')>Selesai</option>
            </select>
            <button type="submit" class="filter-btn">Filter</button>
            @if ($currentSearch || $currentStatus)
                <a href="{{ route('siswa.consultations.index') }}" class="filter-btn-reset">Reset</a>
            @endif
        </form>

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
                            <td>
                                <span class="student-status-badge status-{{ $consultation->status }}">
                                    {{ ucfirst($consultation->status) }}
                                </span>
                            </td>
                            <td>
                                <div style="display:flex;gap:8px;flex-wrap:wrap;align-items:center;">
                                    <a href="{{ route('siswa.consultations.show', $consultation->id) }}" class="btn-action btn-action-secondary">Detail</a>
                                    <form method="POST" action="{{ route('siswa.consultations.destroy', $consultation->id) }}" onsubmit="return confirm('Apakah kamu yakin ingin menghapus riwayat konsultasi ini?');" class="inline-form">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn-action btn-danger">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td class="student-empty-state" colspan="7">Tidak ada data konsultasi yang sesuai.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
@endsection
