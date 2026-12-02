@extends('layouts.app')

@section('title', 'Profil')
@section('body-class', 'admin-dashboard ' . ($user->role !== 'admin' ? 'student-dashboard' : ''))
@section('brand-href', $user->role === 'siswa' ? route('siswa.dashboard') : ($user->role === 'guru' ? route('guru.dashboard') : route('admin.dashboard')))
@section('nav-label', $user->role === 'siswa' ? 'Navigasi siswa' : ($user->role === 'guru' ? 'Navigasi guru' : 'Navigasi admin'))

@section('sidebar-nav')
    @if ($user->role === 'siswa')
        @include('layouts.partials.sidebar-siswa', ['active' => 'profile'])
    @elseif ($user->role === 'guru')
        @include('layouts.partials.sidebar-guru', ['active' => 'profile'])
    @else
        @include('layouts.partials.sidebar-admin', ['active' => 'profile'])
    @endif
@endsection

@section('user-role-label')
    @if ($user->role === 'siswa')
        Siswa
    @elseif ($user->role === 'guru')
        Guru{{ $user->subject ? ' · '.$user->subject : '' }}
    @else
        Administrator
    @endif
@endsection

@section('content')
    <header class="topbar">
        <div>
            <h1>Profil Saya</h1>
            <p class="topbar-subtitle">Lihat dan perbarui informasi akun kamu.</p>
        </div>
        <div class="admin-profile">
            <span class="profile-avatar">{{ strtoupper(substr($user->name, 0, 1)) }}</span>
            <span class="profile-name">{{ $user->name }}</span>
        </div>
    </header>

    @if (session('status'))
        <div class="student-status-message" role="status">{{ session('status') }}</div>
    @endif

    <section class="student-profile">
        <div class="section-heading">
            <h2>Informasi Akun</h2>
        </div>

        <dl class="student-profile-grid">
            <div class="student-detail">
                <dt>Nama</dt>
                <dd>{{ $user->name }}</dd>
            </div>
            <div class="student-detail">
                <dt>Email</dt>
                <dd>{{ $user->email }}</dd>
            </div>
            <div class="student-detail">
                <dt>Peran</dt>
                <dd>{{ ucfirst($user->role) }}</dd>
            </div>
            @if ($user->role === 'siswa')
                <div class="student-detail">
                    <dt>Kelas</dt>
                    <dd>{{ $user->kelas ?? '-' }}</dd>
                </div>
            @endif
            @if ($user->role === 'guru')
                <div class="student-detail">
                    <dt>Mata Pelajaran</dt>
                    <dd>{{ $user->subject ?? '-' }}</dd>
                </div>
            @endif
        </dl>
    </section>

    <section class="users-section student-form-panel">
        <h2>Edit Profil</h2>
        <p>Perbarui data akun kamu. Kosongkan password jika tidak ingin mengganti.</p>

        @if ($errors->any())
            <div class="student-form-error" role="alert">
                Periksa kembali isian yang ditandai.
            </div>
        @endif

        <form method="POST" action="{{ route('profile.update') }}">
            @csrf
            @method('PUT')

            <div class="student-form-grid">
                <div class="student-form-field">
                    <label for="name">Nama Lengkap</label>
                    <input id="name" name="name" type="text" value="{{ old('name', $user->name) }}" required>
                    @error('name')
                        <span class="student-field-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="student-form-field">
                    <label for="email">Email</label>
                    <input id="email" name="email" type="email" value="{{ old('email', $user->email) }}" required>
                    @error('email')
                        <span class="student-field-error">{{ $message }}</span>
                    @enderror
                </div>

                @if ($user->role === 'siswa')
                    <div class="student-form-field">
                        <label for="kelas">Kelas</label>
                        <select id="kelas" name="kelas" required>
                            <option value="">Pilih kelas</option>
                            @foreach (['X', 'XI', 'XII'] as $class)
                                <option value="{{ $class }}" @selected(old('kelas', $user->kelas) === $class)>Kelas {{ $class }}</option>
                            @endforeach
                        </select>
                        @error('kelas')
                            <span class="student-field-error">{{ $message }}</span>
                        @enderror
                    </div>
                @endif

                @if ($user->role === 'guru')
                    <div class="student-form-field">
                        <label for="subject">Mata Pelajaran</label>
                        <input id="subject" name="subject" type="text" value="{{ old('subject', $user->subject) }}" required>
                        @error('subject')
                            <span class="student-field-error">{{ $message }}</span>
                        @enderror
                    </div>
                @endif

                <div class="student-form-field">
                    <label for="password">Password Baru</label>
                    <input id="password" name="password" type="password" autocomplete="new-password">
                    @error('password')
                        <span class="student-field-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="student-form-field">
                    <label for="password_confirmation">Konfirmasi Password</label>
                    <input id="password_confirmation" name="password_confirmation" type="password" autocomplete="new-password">
                </div>
            </div>

            <div class="student-form-actions">
                <button type="submit">Simpan Perubahan</button>
            </div>
        </form>
    </section>
@endsection
