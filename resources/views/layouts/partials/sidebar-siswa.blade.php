<a class="sidebar-link {{ ($active ?? '') === 'dashboard' ? 'active' : '' }}" href="{{ route('siswa.dashboard') }}">
    <span class="nav-symbol"><x-icon name="dashboard" /></span>
    Dashboard
</a>
<a class="sidebar-link {{ ($active ?? '') === 'create' ? 'active' : '' }}" href="{{ route('siswa.consultations.create') }}">
    <span class="nav-symbol"><x-icon name="plus" /></span>
    Buat Konsultasi
</a>
<a class="sidebar-link {{ ($active ?? '') === 'consultations' ? 'active' : '' }}" href="{{ route('siswa.consultations.index') }}">
    <span class="nav-symbol"><x-icon name="list" /></span>
    Riwayat Konsultasi
</a>
<a class="sidebar-link {{ ($active ?? '') === 'profile' ? 'active' : '' }}" href="{{ route('profile.show') }}">
    <span class="nav-symbol"><x-icon name="user" /></span>
    Profil
</a>
