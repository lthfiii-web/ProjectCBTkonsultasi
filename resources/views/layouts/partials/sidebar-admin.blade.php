<a class="sidebar-link {{ ($active ?? '') === 'dashboard' ? 'active' : '' }}" href="{{ route('admin.dashboard') }}">
    <span class="nav-symbol"><x-icon name="dashboard" /></span>
    Ringkasan
</a>
<a class="sidebar-link {{ ($active ?? '') === 'users' ? 'active' : '' }}" href="{{ route('admin.users.index') }}">
    <span class="nav-symbol"><x-icon name="users" /></span>
    Data Pengguna
</a>
<a class="sidebar-link {{ ($active ?? '') === 'consultations' ? 'active' : '' }}" href="{{ route('admin.consultations.index') }}">
    <span class="nav-symbol"><x-icon name="list" /></span>
    Semua Konsultasi
</a>
<a class="sidebar-link {{ ($active ?? '') === 'profile' ? 'active' : '' }}" href="{{ route('profile.show') }}">
    <span class="nav-symbol"><x-icon name="user" /></span>
    Profil
</a>
