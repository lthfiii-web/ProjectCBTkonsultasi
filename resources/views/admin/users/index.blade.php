@extends('layouts.app')

@section('title', 'Data Pengguna')
@section('body-class', 'admin-dashboard')
@section('brand-href', route('admin.dashboard'))
@section('nav-label', 'Navigasi admin')

@section('sidebar-nav')
    @include('layouts.partials.sidebar-admin', ['active' => 'users'])
@endsection

@section('user-role-label', 'Administrator')

@section('content')
    <header class="topbar">
        <div>
            <h1>Data pengguna</h1>
            <p class="topbar-subtitle">Kelola akun siswa, guru, dan admin yang terdaftar.</p>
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
        <div class="student-form-error" role="alert">{{ $errors->first() }}</div>
    @endif

    <section class="users-section">
        <div class="section-heading">
            <div>
                <h2>Daftar akun</h2>
                <p class="section-subtitle">{{ $users->count() }} akun terdaftar</p>
            </div>
        </div>

        <form method="GET" action="{{ route('admin.users.index') }}" class="filter-bar">
            <input
                type="text"
                name="search"
                class="filter-search"
                placeholder="Cari nama atau email pengguna..."
                value="{{ $currentSearch }}"
            >
            <select name="role" class="filter-select">
                <option value="">Semua Peran</option>
                <option value="siswa" @selected($currentRole === 'siswa')>Siswa</option>
                <option value="guru" @selected($currentRole === 'guru')>Guru</option>
                <option value="admin" @selected($currentRole === 'admin')>Admin</option>
            </select>
            <button type="submit" class="filter-btn">Filter</button>
            @if ($currentSearch || $currentRole)
                <a href="{{ route('admin.users.index') }}" class="filter-btn-reset">Reset</a>
            @endif
        </form>

        <div class="table-scroll">
            <table>
                <thead>
                    <tr>
                        <th>Nama</th>
                        <th>Email</th>
                        <th>Peran</th>
                        <th>Keterangan</th>
                        <th>Bergabung</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($users as $user)
                        <tr>
                            <td>
                                <div class="table-user">
                                    <span class="table-avatar">{{ strtoupper(substr($user->name, 0, 1)) }}</span>
                                    <span><strong>{{ $user->name }}</strong></span>
                                </div>
                            </td>
                            <td>{{ $user->email }}</td>
                            <td>
                                <span class="role-badge role-{{ $user->role }}">
                                    {{ ucfirst($user->role) }}
                                </span>
                            </td>
                            <td>
                                @if ($user->role === 'siswa')
                                    Kelas {{ $user->kelas ?? '-' }}
                                @elseif ($user->role === 'guru')
                                    {{ $user->subject ? 'Mapel: '.$user->subject : '-' }}
                                @else
                                    Administrator
                                @endif
                            </td>
                            <td>{{ $user->created_at ? $user->created_at->format('d M Y') : '-' }}</td>
                            <td>
                                @if ($user->id !== auth()->id())
                                    <form method="POST" action="{{ route('admin.users.destroy', $user->id) }}" onsubmit="return confirm('Apakah Anda yakin ingin menghapus akun {{ $user->name }}?');" class="form-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn-action btn-danger">
                                            Hapus
                                        </button>
                                    </form>
                                @else
                                    <div class="cell-note">(Akun Anda)</div>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td class="empty-state" colspan="6">Tidak ada pengguna yang sesuai.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
@endsection
