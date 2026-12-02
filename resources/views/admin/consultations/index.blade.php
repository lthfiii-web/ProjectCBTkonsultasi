@extends('layouts.app')

@section('title', 'Semua Konsultasi')
@section('body-class', 'admin-dashboard')
@section('brand-href', route('admin.dashboard'))
@section('nav-label', 'Navigasi admin')

@section('sidebar-nav')
    @include('layouts.partials.sidebar-admin', ['active' => 'consultations'])
@endsection

@section('user-role-label', 'Administrator')

@section('content')
    <header class="topbar">
        <div>
            <h1>Semua konsultasi</h1>
            <p class="topbar-subtitle">Pantau seluruh pengajuan konsultasi antara siswa dan guru.</p>
        </div>
        <div class="admin-profile">
            <span class="profile-avatar">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</span>
            <span class="profile-name">{{ auth()->user()->name }}</span>
        </div>
    </header>

    @if (session('status'))
        <div class="student-status-message" role="status">{{ session('status') }}</div>
    @endif

    <section class="users-section">
        <div class="section-heading">
            <div>
                <h2>Daftar konsultasi</h2>
                <a href="{{ route('admin.consultations.export.pdf') }}">
                    Download PDF
                </a>
                <p class="section-subtitle">{{ $consultations->count() }} konsultasi tercatat</p>
            </div>
        </div>

        <form method="GET" action="{{ route('admin.consultations.index') }}" class="filter-bar">
            <input type="text" name="search" class="filter-search" placeholder="Cari siswa, guru, topik, atau mapel..."
                value="{{ $currentSearch }}">
            <select name="status" class="filter-select">
                <option value="">Semua Status</option>
                <option value="menunggu" @selected($currentStatus === 'menunggu')>Menunggu</option>
                <option value="diproses" @selected($currentStatus === 'diproses')>Diproses</option>
                <option value="selesai" @selected($currentStatus === 'selesai')>Selesai</option>
            </select>
            <button type="submit" class="filter-btn">Filter</button>
            @if ($currentSearch || $currentStatus)
                <a href="{{ route('admin.consultations.index') }}" class="filter-btn-reset">Reset</a>
            @endif
        </form>

        <div class="table-scroll">
            <table>
                <thead>
                    <tr>
                        <th>Siswa</th>
                        <th>Guru</th>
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
                            <td>
                                <strong>{{ $consultation->student->name }}</strong>
                                <div class="cell-note">Kelas {{ $consultation->student->kelas ?? '-' }}</div>
                            </td>
                            <td>{{ $consultation->teacher ? $consultation->teacher->name : 'Belum dipilih' }}</td>
                            <td>{{ $consultation->subject }}</td>
                            <td>{{ $consultation->topic }}</td>
                            <td>{{ $consultation->tanggal ? $consultation->tanggal->format('d M Y') : $consultation->created_at->format('d M Y') }}
                            </td>
                            <td>
                                <span class="student-status-badge status-{{ $consultation->status }}">
                                    {{ ucfirst($consultation->status) }}
                                </span>
                            </td>
                            <td>
                                <form method="POST" action="{{ route('admin.consultations.destroy', $consultation->id) }}"
                                    onsubmit="return confirm('Apakah Anda yakin ingin menghapus data konsultasi ini?');"
                                    class="form-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn-action btn-danger">
                                        Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td class="empty-state" colspan="7">Tidak ada data konsultasi yang sesuai.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
@endsection
