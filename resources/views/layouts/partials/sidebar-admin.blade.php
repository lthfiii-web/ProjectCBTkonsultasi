<a href="{{ route('admin.dashboard') }}" class="sidebar-link {{ $active === 'dashboard' ? 'active' : '' }}" @if($active === 'dashboard') aria-current="page" @endif>
    <x-icon name="dashboard" />
    <span>Dashboard</span>
</a>
<a href="{{ route('admin.users.index') }}" class="sidebar-link {{ $active === 'users' ? 'active' : '' }}" @if($active === 'users') aria-current="page" @endif>
    <x-icon name="users" />
    <span>Pengguna</span>
</a>
<a href="{{ route('admin.consultations.index') }}" class="sidebar-link {{ $active === 'consultations' ? 'active' : '' }}" @if($active === 'consultations') aria-current="page" @endif>
    <x-icon name="list" />
    <span>Konsultasi</span>
</a>
<a href="{{ route('profile.show') }}" class="sidebar-link {{ $active === 'profile' ? 'active' : '' }}" @if($active === 'profile') aria-current="page" @endif>
    <x-icon name="user" />
    <span>Profil</span>
</a>
