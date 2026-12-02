@extends('layouts.app')

@section('title', 'Data Konsultasi Siswa')
@section('body-class', 'admin-dashboard student-dashboard')
@section('brand-href', route('guru.dashboard'))
@section('nav-label', 'Navigasi guru')

@section('sidebar-nav')
    @include('layouts.partials.sidebar-guru', ['active' => 'consultations'])
@endsection

@section('user-role-label', 'Guru' . (auth()->user()->subject ? ' · ' . auth()->user()->subject : ''))

@section('content')
    <header class="topbar">
        <div>
            <h1>Data konsultasi</h1>
            <p class="topbar-subtitle">Lihat dan tindak lanjuti konsultasi yang diajukan siswa.</p>
        </div>
        <div class="admin-profile">
            <span class="profile-avatar">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</span>
            <span class="profile-name">{{ auth()->user()->name }}</span>
        </div>
    </header>

    @if (session('status'))
        <div class="student-status-message" role="status">{{ session('status') }}</div>
    @endif

    <section class="users-section student-consultations">
        <div class="section-heading">
            <div>
                <h2>Semua Konsultasi Masuk</h2>
                <p class="student-section-subtitle">Daftar pertanyaan dan permohonan konsultasi yang diajukan siswa</p>
            </div>
        </div>

        <form method="GET" action="{{ route('guru.consultations.index') }}" class="filter-bar">
            <input
                type="text"
                name="search"
                class="filter-search"
                placeholder="Cari nama siswa, topik, mapel..."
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
                <a href="{{ route('guru.consultations.index') }}" class="filter-btn-reset">Reset</a>
            @endif
        </form>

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
                                    Detail & Respon
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td class="student-empty-state" colspan="7">
                                <span class="student-empty-icon"><x-icon name="inbox" /></span>
                                Tidak ada konsultasi yang sesuai dengan pencarian.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
@endsection
