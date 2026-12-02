<a class="sidebar-link {{ ($active ?? '') === 'dashboard' ? 'active' : '' }}" href="{{ route('guru.dashboard') }}">
    <span class="nav-symbol"><x-icon name="dashboard" /></span>
    Dashboard
</a>
<a class="sidebar-link {{ ($active ?? '') === 'consultations' ? 'active' : '' }}" href="{{ route('guru.consultations.index') }}">
    <span class="nav-symbol"><x-icon name="list" /></span>
    Data Konsultasi
</a>
<a class="sidebar-link {{ ($active ?? '') === 'schedules' ? 'active' : '' }}" href="{{ route('guru.schedules.index') }}">
    <span class="nav-symbol"><x-icon name="calendar" /></span>
    Jadwal Aktif
</a>
<a class="sidebar-link {{ ($active ?? '') === 'profile' ? 'active' : '' }}" href="{{ route('profile.show') }}">
    <span class="nav-symbol"><x-icon name="user" /></span>
    Profil
</a>
