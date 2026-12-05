<a href="{{ route('siswa.dashboard') }}" class="sidebar-link {{ $active === 'dashboard' ? 'active' : '' }}" @if($active === 'dashboard') aria-current="page" @endif>
    <x-icon name="dashboard" />
    <span>Dashboard</span>
</a>
<a href="{{ route('siswa.consultations.create') }}" class="sidebar-link {{ $active === 'create' ? 'active' : '' }}" @if($active === 'create') aria-current="page" @endif>
    <x-icon name="plus" />
    <span>Buat Konsultasi</span>
</a>
<a href="{{ route('siswa.consultations.index') }}" class="sidebar-link {{ $active === 'consultations' ? 'active' : '' }}" @if($active === 'consultations') aria-current="page" @endif>
    <x-icon name="list" />
    <span>Riwayat</span>
</a>
<a href="{{ route('profile.show') }}" class="sidebar-link {{ $active === 'profile' ? 'active' : '' }}" @if($active === 'profile') aria-current="page" @endif>
    <x-icon name="user" />
    <span>Profil</span>
</a>
