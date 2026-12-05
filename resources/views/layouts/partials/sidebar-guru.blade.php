<a href="{{ route('guru.dashboard') }}" class="sidebar-link {{ $active === 'dashboard' ? 'active' : '' }}" @if($active === 'dashboard') aria-current="page" @endif>
    <x-icon name="dashboard" />
    <span>Dashboard</span>
</a>
<a href="{{ route('guru.consultations.index') }}" class="sidebar-link {{ $active === 'consultations' ? 'active' : '' }}" @if($active === 'consultations') aria-current="page" @endif>
    <x-icon name="list" />
    <span>Konsultasi</span>
</a>
<a href="{{ route('guru.schedules.index') }}" class="sidebar-link {{ $active === 'schedules' ? 'active' : '' }}" @if($active === 'schedules') aria-current="page" @endif>
    <x-icon name="calendar" />
    <span>Jadwal</span>
</a>
<a href="{{ route('profile.show') }}" class="sidebar-link {{ $active === 'profile' ? 'active' : '' }}" @if($active === 'profile') aria-current="page" @endif>
    <x-icon name="user" />
    <span>Profil</span>
</a>
